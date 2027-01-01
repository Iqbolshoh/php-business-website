<?php
include 'check.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ok = $query->eQuery(
        'UPDATE statistics SET count = ?, title = ?, description = ? WHERE id = ?',
        [(int) $_POST['count'], trim((string) $_POST['title']), trim((string) $_POST['description']), (int) $_POST['id']]
    );
    header('Location: statistics.php?updated=' . ($ok ? 'true' : 'false'));
}
exit();
