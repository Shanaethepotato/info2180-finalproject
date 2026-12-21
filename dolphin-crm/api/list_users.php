<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requires_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    respond(false, 'Method not allowed.');
}

header('Cache-Control: no-store');
$stmt = $pdo->query(
    'SELECT id, firstname, lastname, email, role, created_at
     FROM Users ORDER BY created_at DESC, id DESC'
);
respond(true, 'Users loaded successfully.', $stmt->fetchAll());
