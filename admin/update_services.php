<?php
include 'check.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ok = $query->eQuery(
        'UPDATE services SET title = ?, description = ? WHERE id = ?',
        [trim((string) $_POST['title']), trim((string) $_POST['description']), (int) $_POST['id']]
    );
    header('Location: services.php?updated=' . ($ok ? 'true' : 'false'));
}
exit();
