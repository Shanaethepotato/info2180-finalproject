<?php
require_once __DIR__ . '/../includes/auth.php';
requires_login();
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    respond(false, 'POST requests only.');
}
$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false) {
    http_response_code(400);
    respond(false, 'Invalid contact ID.');
}
try {
    $db = get_db();
    $stmt = $db->prepare('SELECT id FROM Contacts WHERE id = ?');
    $stmt->execute([$id]);
    if (!$stmt->fetch()) {
        http_response_code(404);
        respond(false, 'Contact not found.');
    }

    $stmt = $db->prepare('UPDATE Contacts SET assigned_to = ?, updated_at = NOW() WHERE id = ?');
    $stmt->execute([(int) $_SESSION['user_id'], $id]);
    respond(true, 'Contact assigned to you.');
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    respond(false, 'Could not assign the contact.');
}
