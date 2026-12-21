<?php
// Adapted from the feature/new-contact branch to the shared directory structure.
require_once __DIR__ . '/../includes/auth.php';
requires_login();
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    respond(false, 'POST requests only.');
}

$fields = [
    'title' => 10, 'firstname' => 100, 'lastname' => 100,
    'email' => 255, 'telephone' => 20, 'company' => 150, 'type' => 20
];
$contact = [];
$errors = [];

foreach ($fields as $field => $max) {
    $value = $_POST[$field] ?? '';
    $contact[$field] = is_string($value) ? trim(strip_tags($value)) : '';
    if ($contact[$field] === '') {
        $errors[$field] = ucfirst($field) . ' is required.';
    } elseif (strlen($contact[$field]) > $max) {
        $errors[$field] = ucfirst($field) . " must be at most $max characters.";
    }
}

if (!filter_var($contact['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Enter a valid email address.';
}
if (!in_array($contact['type'], ['Sales Lead', 'Support'], true)) {
    $errors['type'] = 'Choose Sales Lead or Support.';
}
if (!preg_match('/^[0-9+(). -]+$/', $contact['telephone'])) {
    $errors['telephone'] = 'Enter a valid telephone number.';
}
$assignedTo = filter_var($_POST['assigned_to'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($assignedTo === false) {
    $errors['assigned_to'] = 'Choose a user.';
} else {
    $check = $pdo->prepare('SELECT id FROM Users WHERE id = ?');
    $check->execute([$assignedTo]);
    if (!$check->fetch()) $errors['assigned_to'] = 'That user does not exist.';
}

if ($errors) {
    http_response_code(422);
    respond(false, 'Please correct the form errors.', ['errors' => $errors]);
}

try {
    $statement = $pdo->prepare(
        'INSERT INTO Contacts (title, firstname, lastname, email, telephone, company, type, assigned_to, created_by, created_at, updated_at)
         VALUES (:title, :firstname, :lastname, :email, :telephone, :company, :type, :assigned_to, :created_by, NOW(), NOW())'
    );
    $contact['assigned_to'] = $assignedTo;
    $contact['created_by'] = (int) $_SESSION['user_id'];
    $statement->execute($contact);
    respond(true, 'Contact created successfully.', ['id' => (int) $pdo->lastInsertId()]);
} catch (PDOException $exception) {
    if ($exception->getCode() === '23000') {
        http_response_code(409);
        respond(false, 'Could not save the contact. Check that the email is not already in use.');
    }
    error_log($exception->getMessage());
    http_response_code(500);
    respond(false, 'Could not save the contact.');
}
