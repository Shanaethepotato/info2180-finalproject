<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ / 'includes/auth.php';
requires_login();

$users = $pdo->query('SELECT id, firstname, lastname FROM Users ORDER BY lastname, firstname')->fetchAll();