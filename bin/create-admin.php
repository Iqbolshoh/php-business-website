<?php

/*
 * Creates (or resets) an admin account from the command line.
 *
 *   php bin/create-admin.php <username> ["Full Name"]
 *
 * The password is taken from the ADMIN_PASSWORD environment variable; when it
 * is not set, a random 16-character password is generated and printed once.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../config.php';

$username = strtolower(trim($argv[1] ?? ''));
$name = trim($argv[2] ?? '') ?: $username;

if (!preg_match('/^[a-z0-9_]{3,30}$/', $username)) {
    fwrite(STDERR, "Usage: php bin/create-admin.php <username> [\"Full Name\"]\n");
    fwrite(STDERR, "The username must be 3-30 characters: a-z, 0-9 and _.\n");
    exit(1);
}

$password = getenv('ADMIN_PASSWORD');
$generated = false;
if ($password === false || $password === '') {
    $password = substr(rtrim(strtr(base64_encode(random_bytes(12)), '+/', 'Ab'), '='), 0, 16);
    $generated = true;
} elseif (strlen($password) < 8) {
    fwrite(STDERR, "ADMIN_PASSWORD must be at least 8 characters long.\n");
    exit(1);
}

$db = new Database();
$hash = $db->hashPassword($password);
$existing = $db->select('users', 'id', 'WHERE username = ?', [$username]);

$ok = $existing
    ? $db->update('users', ['name' => $name, 'password' => $hash], 'WHERE id = ?', [$existing[0]['id']])
    : $db->insert('users', ['name' => $name, 'username' => $username, 'password' => $hash]);

if (!$ok) {
    fwrite(STDERR, "Could not save the admin account. Check the database settings.\n");
    exit(1);
}

echo ($existing ? 'Updated' : 'Created') . " admin \"$username\".\n";
if ($generated) {
    echo "Generated password: $password\n";
}
