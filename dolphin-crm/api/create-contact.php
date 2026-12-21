<?php
// api/create-contact.php - creates a contact (called by views/new_contact.php through app.js)
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

requires_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    respond(false, 'POST requests only.');
}

$fields = ['title', 'firstname', 'lastname', 'email', 'telephone', 'company', 'type'];
$contact = [];

// trim and strip tags from every text field
foreach ($fields as $field) {
    $contact[$field] = trim(strip_tags($_POST[$field] ?? ''));
}

$assignedTo = filter_var($_POST['assigned_to'] ?? null, FILTER_VALIDATE_INT);
$errors = [];

foreach ($fields as $field) {
    if ($contact[$field] === '') {
        $errors[$field] = ucfirst($field) . ' is required.';
    }
}

$limits = ['firstname' => 100, 'lastname' => 100, 'email' => 255, 'telephone' => 20, 'company' => 150];
foreach ($limits as $field => $max) {
    if (!isset($errors[$field]) && mb_strlen($contact[$field]) > $max) {
        $errors[$field] = ucfirst($field) . " must be $max characters or fewer.";
    }
}

if (!isset($errors['title']) && !in_array($contact['title'], ['Mr', 'Mrs', 'Ms', 'Dr', 'Prof'], true)) {
    $errors['title'] = 'Choose a valid title.';
}

if (!isset($errors['email']) && !filter_var($contact['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Enter a valid email address.';
}

if (!isset($errors['telephone']) && !preg_match('/^[0-9+()\-\s]{7,20}$/', $contact['telephone'])) {
    $errors['telephone'] = 'Enter a valid telephone number.';
}

if (!isset($errors['type']) && !in_array($contact['type'], ['Sales Lead', 'Support'], true)) {
    $errors['type'] = 'Choose Sales Lead or Support.';
}

if ($assignedTo === false || $assignedTo === null) {
    $errors['assigned_to'] = 'Choose a user.';
} else {
    $checkUser = $pdo->prepare('SELECT id FROM Users WHERE id = :id');
    $checkUser->execute(['id' => $assignedTo]);
    if (!$checkUser->fetch()) {
        $errors['assigned_to'] = 'That user does not exist.';
    }
}

if ($errors) {
    http_response_code(422);
    respond(false, implode(' ', $errors), ['errors' => $errors]);
}

$statement = $pdo->prepare(
    'INSERT INTO Contacts (title, firstname, lastname, email, telephone, company, type, assigned_to, created_by, created_at, updated_at)
     VALUES (:title, :firstname, :lastname, :email, :telephone, :company, :type, :assigned_to, :created_by, NOW(), NOW())'
);

try {
    $statement->execute([
        'title'       => $contact['title'],
        'firstname'   => $contact['firstname'],
        'lastname'    => $contact['lastname'],
        'email'       => $contact['email'],
        'telephone'   => $contact['telephone'],
        'company'     => $contact['company'],
        'type'        => $contact['type'],
        'assigned_to' => $assignedTo,
        'created_by'  => (int) $_SESSION['user_id'],
    ]);

    respond(true, 'Contact created successfully.', ['id' => (int) $pdo->lastInsertId()]);
} catch (PDOException $exception) {
    if ($exception->getCode() === '23000') {
        http_response_code(409);
        respond(false, 'A contact with that email already exists.');
    }
    http_response_code(500);
    respond(false, 'Could not save the contact. Please try again.');
}
