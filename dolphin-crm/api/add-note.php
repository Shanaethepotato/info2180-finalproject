<?php
require_once __DIR__ . '/../includes/auth.php';
requires_login();
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    respond(false, 'POST requests only.');
}
$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$rawComment = $_POST['comment'] ?? '';
$comment = is_string($rawComment) ? trim(strip_tags($rawComment)) : '';

if ($id === false || $comment === '' || strlen($comment) > 10000) {
    http_response_code(422);
    respond(false, 'Enter a valid contact ID and a note of up to 10,000 characters.');
}
$db = null;
try {
    $db = get_db();
    $stmt = $db->prepare('SELECT id FROM Contacts WHERE id = ?');
    $stmt->execute([$id]);
    if (!$stmt->fetch()) {
        http_response_code(404);
        respond(false, 'Contact not found.');
    }
    $db->beginTransaction();
    $stmt = $db->prepare('INSERT INTO Notes (contact_id, comment, created_by, created_at) VALUES (?, ?, ?, NOW())');
    $stmt->execute([$id, $comment, (int) $_SESSION['user_id']]);
    $stmt = $db->prepare('UPDATE Contacts SET updated_at = NOW() WHERE id = ?');
    $stmt->execute([$id]);
    $db->commit();
    respond(true, 'Note added successfully.');
} catch (PDOException $e) {
    if ($db && $db->inTransaction()) $db->rollBack();
    error_log($e->getMessage());
    http_response_code(500);
    respond(false, 'Could not save the note.');
}
