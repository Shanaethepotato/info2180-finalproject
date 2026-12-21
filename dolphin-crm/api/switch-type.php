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

    $stmt = $db->prepare("SELECT type FROM Contacts WHERE id = ?");
    $stmt->execute([$id]);
    $contact = $stmt->fetch();

    if (!$contact) {
        http_response_code(404);
        respond(false, 'Contact not found.');
    }

    if ($contact['type'] == 'Sales Lead') {
        $newType = 'Support';
    } else {
        $newType = 'Sales Lead';
    }

    $stmt = $db->prepare("UPDATE Contacts SET type = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$newType, $id]);

    respond(true, 'Contact type changed.', ['type' => $newType]);