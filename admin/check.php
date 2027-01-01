<?php

// Shared bootstrap for every admin page: session, login check and CSRF guard.

require_once __DIR__ . '/session.php';

include __DIR__ . '/../config.php';
$query = new Database();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: ./login/');
    exit;
}

// Every state-changing request (any POST, or a GET carrying ?delete=) must carry the CSRF token.
if (($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['delete'])) && !csrf_valid()) {
    http_response_code(419);
    exit('Your session has expired. Please reload the page and try again.');
}
