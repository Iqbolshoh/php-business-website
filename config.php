<?php

/*
 * Database connection and shared helpers.
 *
 * Connection settings are read from environment variables (DB_HOST, DB_USER,
 * DB_PASS, DB_NAME) or from an optional, git-ignored config.local.php that
 * returns an array with the same keys. Nothing secret lives in this file.
 */

mysqli_report(MYSQLI_REPORT_OFF);

class Database
{
    private $conn;

    public function __construct()
    {
        $settings = [
            'DB_HOST' => 'localhost',
            'DB_USER' => 'root',
            'DB_PASS' => '',
            'DB_NAME' => 'business_website',
        ];

        $localFile = __DIR__ . '/config.local.php';
        $local = is_file($localFile) ? require $localFile : [];

        foreach ($settings as $key => $default) {
            $env = getenv($key);
            if (is_array($local) && array_key_exists($key, $local)) {
                $settings[$key] = $local[$key];
            } elseif ($env !== false) {
                $settings[$key] = $env;
            }
        }

        $this->conn = new mysqli($settings['DB_HOST'], $settings['DB_USER'], $settings['DB_PASS'], $settings['DB_NAME']);

        if ($this->conn->connect_error) {
            error_log('Database connection failed: ' . $this->conn->connect_error);
            http_response_code(500);
            exit('The site is temporarily unavailable. Please try again later.');
        }

        $this->conn->set_charset('utf8mb4');
    }

    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    public function validate($value)
    {
        $value = trim((string) $value);
        $value = stripslashes($value);
        $value = str_replace(
            ['‘', '’', '“', '”', '"', '„', '‟', '‹', '›', '«', '»', '`', '´', '❛', '❜', '❝', '❞', '〝', '〞'],
            "'",
            $value
        );
        return $value;
    }

    /**
     * Runs a prepared statement. SELECT queries return all rows, other
     * queries return true on success; every failure returns false.
     */
    public function eQuery($sql, $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log('SQL prepare failed: ' . $this->conn->error);
            return false;
        }

        if (!empty($params)) {
            $params = array_map(fn($p) => $p === null ? null : (string) $p, array_values($params));
            $stmt->bind_param(str_repeat('s', count($params)), ...$params);
        }

        if (!$stmt->execute()) {
            error_log('SQL execute failed: ' . $stmt->error);
            return false;
        }

        if (stripos(ltrim($sql), 'SELECT') === 0) {
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        return true;
    }

    /**
     * $table, $columns and $condition come from code only; user input must
     * be passed through $params and referenced with "?" placeholders.
     */
    public function select($table, $columns = '*', $condition = '', $params = [])
    {
        $rows = $this->eQuery("SELECT $columns FROM $table $condition", $params);
        return is_array($rows) ? $rows : [];
    }

    public function getById($table, $id)
    {
        $rows = $this->select($table, '*', 'WHERE id = ?', [(int) $id]);
        return $rows ? $rows[0] : null;
    }

    public function insert($table, $data)
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        return $this->eQuery("INSERT INTO $table ($columns) VALUES ($placeholders)", array_values($data));
    }

    public function update($table, $data, $condition = '', $params = [])
    {
        $set = implode(', ', array_map(fn($key) => "$key = ?", array_keys($data)));
        return $this->eQuery("UPDATE $table SET $set $condition", array_merge(array_values($data), $params));
    }

    public function delete($table, $condition = '', $params = [])
    {
        return $this->eQuery("DELETE FROM $table $condition", $params);
    }

    public function hashPassword($password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * Returns the user row on success, null otherwise. Accounts created by
     * older versions (HMAC-SHA256 hashes) are upgraded to password_hash()
     * on their first successful login.
     */
    public function login($username, $password, $table = 'users')
    {
        $rows = $this->select($table, '*', 'WHERE username = ? LIMIT 1', [$this->validate($username)]);
        if (!$rows) {
            return null;
        }

        $user = $rows[0];
        $stored = (string) $user['password'];

        if (password_get_info($stored)['algoName'] !== 'unknown') {
            if (!password_verify($password, $stored)) {
                return null;
            }
            if (password_needs_rehash($stored, PASSWORD_DEFAULT)) {
                $this->update($table, ['password' => $this->hashPassword($password)], 'WHERE id = ?', [$user['id']]);
            }
            return $user;
        }

        $legacy = hash_hmac('sha256', $password, 'iqbolshoh');
        if (hash_equals($stored, $legacy)) {
            $this->update($table, ['password' => $this->hashPassword($password)], 'WHERE id = ?', [$user['id']]);
            return $user;
        }

        return null;
    }

    public function lastInsertId()
    {
        return $this->conn->insert_id;
    }
}

/** HTML-escapes a value for output. */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Returns the session CSRF token, creating it on first use. */
function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** True when the request carries the session CSRF token (form field, query string or X-CSRF-Token header). */
function csrf_valid()
{
    $sent = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return is_string($sent) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $sent);
}

/**
 * Validates one uploaded image and moves it into $targetDir under a random
 * name. Only JPEG, PNG, GIF and WebP up to 5 MB are accepted, checked by
 * content, not by the client-supplied name. Returns the new file name or null.
 */
function store_uploaded_image($tmpName, $error, $size, $targetDir, $prefix = '')
{
    if ($error !== UPLOAD_ERR_OK || $size <= 0 || $size > 5 * 1024 * 1024 || !is_uploaded_file($tmpName)) {
        return null;
    }

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmpName);
    if (!isset($allowed[$mime]) || @getimagesize($tmpName) === false) {
        return null;
    }

    $name = $prefix . bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($tmpName, rtrim($targetDir, '/') . '/' . $name)) {
        return null;
    }
    return $name;
}

/** Deletes a file only if it really sits inside $baseDir (no path traversal). */
function delete_file_in($baseDir, $relativePath)
{
    $base = realpath($baseDir);
    $path = realpath(rtrim($baseDir, '/') . '/' . $relativePath);
    if ($base && $path && str_starts_with($path, $base . DIRECTORY_SEPARATOR) && is_file($path)) {
        unlink($path);
    }
}
