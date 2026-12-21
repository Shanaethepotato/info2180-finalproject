<?php
require_once __DIR__ . '/response.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requires_login() {
    if (empty($_SESSION['user_id'])) {
        http_response_code(401);
        respond(false, 'You are not logged in.');
    }
}

function requires_admin() {
    requires_login();
    if (($_SESSION['role'] ?? '') !== 'Admin') {
        http_response_code(403);
        respond(false, 'Admin access required.');
    }
}
