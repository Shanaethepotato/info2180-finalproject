<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requires_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    respond(false, 'Method not allowed.');
}

function user_text($key, $default = '') {
    $value = $_POST[$key] ?? $default;
    return is_string($value) ? trim(strip_tags($value)) : '';
}

$firstname = user_text('firstname');
$lastname = user_text('lastname');
$email = user_text('email');
$password = $_POST['password'] ?? '';
$role = user_text('role', 'Member');
$errors = [];

foreach (['First name' => $firstname, 'Last name' => $lastname] as $label => $value) {
    if ($value === '') {
        $errors[] = "$label is required.";
    } elseif (strlen($value) > 100 || !preg_match("/^[\\p{L}][\\p{L}\\s'.-]*$/u", $value)) {
        $errors[] = "$label must be a valid name of up to 100 characters.";
    }
}
if (strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if (!is_string($password) || strlen($password) > 72 || !preg_match('/^(?=.*\d)(?=.*[a-zA-Z])(?=.*[A-Z]).{8,}$/', $password)) {
    $errors[] = 'Password must be 8 to 72 bytes and include a number, a letter and a capital letter.';
}
if (!in_array($role, ['Admin', 'Member'], true)) {
    $errors[] = 'Role must be Admin or Member.';
}
if ($errors) {
    http_response_code(422);
    respond(false, 'Please correct the following errors.', ['errors' => $errors]);
}

try {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare(
        'INSERT INTO Users (firstname, lastname, password, email, role, created_at)
         VALUES (?, ?, ?, ?, ?, NOW())'
    );
    $stmt->execute([$firstname, $lastname, $hash, $email, $role]);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        http_response_code(409);
        respond(false, 'A user with that email address already exists.');
    }
    error_log($e->getMessage());
    http_response_code(500);
    respond(false, 'Could not save the user. Please try again.');
}

respond(true, 'User added successfully.');
