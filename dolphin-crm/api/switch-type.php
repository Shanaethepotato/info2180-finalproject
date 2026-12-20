<?php
    require_once __DIR__ . '/../config.php';
    require_once __DIR__ . '/../includes/auth.php';
    requires_login();

    $id = $_POST['id'];
    $db = get_db();

    $stmt = $db->prepare("SELECT type FROM Contacts WHERE id = ?");
    $stmt->execute([$id]);
    $contact = $stmt->fetch();

    if ($contact['type'] == 'Sales Lead') {
        $newType = 'Support';
    } else {
        $newType = 'Sales Lead';
    }

    $stmt = $db->prepare("UPDATE contacts SET type = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$newType, $id]);