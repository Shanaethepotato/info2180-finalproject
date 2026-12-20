<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    respond(false, 'Method not allowed.');
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    respond(false, 'Email and password are required.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(false, 'Please enter a valid email address.');
}

$stmt = $pdo->prepare('SELECT id, firstname, lastname, password, role FROM Users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();

// Same message for "no such user" and "wrong password" so attackers learn nothing
if (!$user || !password_verify($password, $user['password'])) {
    respond(false, 'Invalid email or password.');
}

session_regenerate_id(true);
$_SESSION['user_id'] = (int) $user['id'];
$_SESSION['role']    = $user['role'];
$_SESSION['name']    = $user['firstname'] . ' ' . $user['lastname'];

respond(true, 'Login successful.', [
    'id'   => (int) $user['id'],
    'name' => $_SESSION['name'],
    'role' => $user['role'],
]);