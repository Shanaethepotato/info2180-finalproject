<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../config.php';

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function clean($value): string {
    return trim(strip_tags((string)$value));
}

function is_logged_in(): bool {
    return !empty($_SESSION['user_id']);
}

function is_admin(): bool {
    return is_logged_in() && ($_SESSION['role'] ?? '') === 'Admin';
}