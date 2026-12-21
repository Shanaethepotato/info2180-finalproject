<?php
    require_once __DIR__ . '/../config.php';
    require_once __DIR__ . '/../includes/auth.php';
    requires_login();

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $comment = trim($_POST['comment'] ?? '');

    if (!$id) {
        http_response_code(422);
        respond(false, 'Invalid contact.');
    }
    if ($comment === '') {
        http_response_code(422);
        respond(false, 'Please enter a note.');
    }

    $db = get_db();

    $stmt = $db->prepare("SELECT id FROM Contacts WHERE id = ?");
    $stmt->execute([$id]);
    if (!$stmt->fetch()) {
        http_response_code(404);
        respond(false, 'Contact not found.');
    }

    $stmt = $db->prepare("INSERT INTO Notes (contact_id, comment, created_by, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$id, $comment, $_SESSION['user_id']]);

    $stmt = $db->prepare("UPDATE Contacts SET updated_at = NOW() WHERE id = ?");
    $stmt->execute([$id]);

    respond(true, 'Note added.');