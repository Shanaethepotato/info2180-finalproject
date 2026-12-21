<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requires_admin();

$stmt = $pdo->query(
    'SELECT id, firstname, lastname, email, role, created_at
     FROM Users
     ORDER BY created_at DESC, id DESC'
);

respond(true, '', $stmt->fetchAll());