<?php
    require_once __DIR__ . '/../config.php';
    require_once __DIR__ . '/../includes/auth.php';
    requires_login();

    $id = $_POST['id'];
    $comment = trim($_POST['comment']);
    $db = get_db();

    if ($comment != '') {
        $stmt = $db->prepare("INSERT INTO Notes (contact_id, comment, created_by, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$id, $comment, $_SESSION['user_id']]);

        $stmt = $db->prepare("UPDATE Contacts SET updated_at = NOW() WHERE id = ?");
        $stmt->execute([$id]);
    }