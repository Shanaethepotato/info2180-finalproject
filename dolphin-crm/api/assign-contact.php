<?php
    require_once __DIR__ . '/../config.php';
    require_once __DIR__ . '/../includes/auth.php';
    requires_login();

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if (!$id) {
        http_response_code(422);
        respond(false, 'Invalid contact.');
    }

    $db = get_db();

    $stmt = $db->prepare("SELECT id FROM Contacts WHERE id = ?");
    $stmt->execute([$id]);
    if (!$stmt->fetch()) {
        http_response_code(404);
        respond(false, 'Contact not found.');
    }

    $stmt = $db->prepare("UPDATE Contacts SET assigned_to = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$_SESSION['user_id'], $id]);

    respond(true, 'Contact assigned to you.');
