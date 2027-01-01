<?php

// Stores a message from the public contact form (AJAX endpoint, returns JSON).

include 'config.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit(json_encode(['status' => 'error', 'message' => 'Method not allowed.']));
}

$query = new Database();

$name = $query->validate($_POST['name'] ?? '');
$email = trim((string) ($_POST['email'] ?? ''));
$subject = $query->validate($_POST['subject'] ?? '');
$message = trim((string) ($_POST['message'] ?? ''));

if ($name === '' || $subject === '' || $message === '') {
    exit(json_encode(['status' => 'error', 'message' => 'Please fill in all fields.']));
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit(json_encode(['status' => 'error', 'message' => 'Please enter a valid email address.']));
}
if (mb_strlen($name) > 255 || mb_strlen($email) > 255 || mb_strlen($subject) > 255 || mb_strlen($message) > 5000) {
    exit(json_encode(['status' => 'error', 'message' => 'Your message is too long.']));
}

$saved = $query->eQuery(
    'INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)',
    [$name, $email, $subject, $message]
);

echo json_encode($saved
    ? ['status' => 'success', 'message' => 'Your message has been sent. Thank you!']
    : ['status' => 'error', 'message' => 'Sorry, the message could not be sent. Please try again later.']);
