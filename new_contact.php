<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requires_login();

$users = $pdo->query('SELECT id, firstname, lastname FROM Users ORDER BY lastname, firstname')->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>New Contact</title>
    <script src="new_contact.js" defer></script>
    <link rel="stylesheet" href="new_contact.css">
</head>
<body>
    <main>
        <h1>New Contact</h1>

        <form id="contact-form">
            <label>Title
                <input name="title" required maxlength="10">
            </label>
            <label>First Name
                <input name="firstname" required maxlength="100">
            </label>
            <label>Last Name
                <input name="lastname" required maxlength="100">
            </label>
            <label>Email
                <input name="email" type="email" required maxlength="255">
            </label>
            <label>Telephone
                <input name="telephone" required maxlength="20">
            </label>
            <label>Company
                <input name="company" required maxlength="150">
            </label>
            <label>Type
                <select name="type" required>
                    <option value="">Choose a type</option>
                    <option value="Sales Lead">Sales Lead</option>
                    <option value="Support">Support</option>
                </select>
            </label>
            <label>Assigned To
                <select name="assigned_to" required>
                    <option value="">Choose a user</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= (int) $user['id'] ?>">
                            <?=htmlspecialchars($user['firstname'] . ' ' . $user['lastname']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <button type="submit">Save</button>
            <p id="form-message" aria-live="polite"></p>
        </form>
    </main>
</body>
</html>
            