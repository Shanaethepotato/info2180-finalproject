<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/response.php';

requires_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    respond(false, 'POST requests only.');
}

$fields = ['title', 'firstname', 'lastname', 'email', 'telephone', 'company', 'type'];
$contact = [];

foreach ($fields as $field){
    $contact[$field] = trim($_POST[$field] ?? '');
}

$assignedTo = filter_var($_POST['assigned_to'] ?? null, FILTER_VALIDATE_INT);
$errors = [];

foreach ($fields as $field){
   if($contact[$field] === '') {
    $errors[$field] = 'This field is required.';
   }
}

if (!filter_var($contact['email'], FILTER_VALIDATE_EMAIL)){
    $errors['email'] = 'Enter a valid email address.';
}

if (!in_array($contact['type'], ['Sales Lead', 'Support'], true)){
    $errors['type'] = "Choose Sales Lead or Support .";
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
    respond(false, 'Please correct the form errors.', ['errors' => $errors]);
}


$statement = $pdo->prepare(
'INSERT INTO Contacts (title, firstname, lastname, email, telephone, company, type, assigned_to, created_by)
VALUES (:title, :firstname, :lastname, :email, :telephone, :company, :type, :assigned_to, :created_by)'
);

try {
    $statement->execute([
        'title' => $contact['title'],
        'firstname' => $contact['firstname'],
        'lastname' => $contact['lastname'],
        'email' => $contact['email'],
        'telephone' => $contact['telephone'],
        'company' => $contact['company'],
        'type' => $contact['type'],
        'assigned_to' => $assignedTo,
        'created_by' => (int) $_SESSION['user_id'],

    ]);

    $contactId = (int) $pdo->lastInsertId();
    respond(true, 'Contact created successfully.', ['id' => $contactId]);
} catch (PDOException $exception) {
    http_response_code(500);
    respond(false, 'Could not save the contact. Check that the email is not already in use.');
}