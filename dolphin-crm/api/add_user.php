<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requires_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    respond(false, 'Method not allowed.');
}

$firstname = trim($_POST['firstname'] ?? '');
$lastname  = trim($_POST['lastname'] ?? '');
$email     = trim($_POST['email'] ?? '');
$password  = $_POST['password'] ?? '';
$role      = trim($_POST['role'] ?? 'Member');

$errors = [];


foreach (['First name' => $firstname, 'Last name' => $lastname] as $label => $value) {
    if ($value === '') {
        $errors[] = "$label is required.";
    } elseif (mb_strlen($value) > 100) {
        $errors[] = "$label must be 100 characters or fewer.";
    } elseif (!preg_match('/^[\p{L}][\p{L}\s\'.-]*$/u', $value)) {
        $errors[] = "$label contains invalid characters.";
    }
}


if ($email === '') {
    $errors[] = 'Email is required.';
} elseif (mb_strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

// Password: at least 8 characters, one number, one letter and one capital letter
if ($password === '') {
    $errors[] = 'Password is required.';
} elseif (!preg_match('/^(?=.*\d)(?=.*[a-zA-Z])(?=.*[A-Z]).{8,}$/', $password)) {
    $errors[] = 'Password must be at least 8 characters and include a number, a letter and a capital letter.';
}


if (!in_array($role, ['Admin', 'Member'], true)) {
    $errors[] = 'Role must be Admin or Member.';
}

if ($errors) {
    respond(false, implode(' ', $errors), ['errors' => $errors]);
}

$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare(
        'INSERT INTO Users (firstname, lastname, password, email, role, created_at)
         VALUES (?, ?, ?, ?, ?, NOW())'
    );
    $stmt->execute([$firstname, $lastname, $hash, $email, $role]);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {   // duplicate email (UNIQUE constraint)
        $msg = 'A user with that email address already exists.';
        respond(false, $msg, ['errors' => [$msg]]);
    }
    http_response_code(500);
    respond(false, 'Could not save the user. Please try again.');
}

respond(true, 'User added successfully.', ['redirect_page' => 'views/users.php?added=1']);