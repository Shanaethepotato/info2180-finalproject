<?php
    require_once __DIR__ . '/../config.php';
    require_once __DIR__ . '/../includes/auth.php';
    requires_login();

    $id = $_POST['id'];
    $db = get_db();

    $stmt = $db->prepare("UPDATE contacts SET assigned_to = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$_SESSION['user_id'], $id]);