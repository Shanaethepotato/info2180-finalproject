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
    $stmt = $db->prepare("UPDATE Contacts
        SET type = CASE WHEN type = 'Sales Lead' THEN 'Support' ELSE 'Sales Lead' END,
            updated_at = NOW()
        WHERE id = ?");
    $stmt->execute([$id]);
    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        respond(false, 'Contact not found.');
    }
    respond(true, 'Contact type updated.');
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    respond(false, 'Could not switch the contact type.');
}
