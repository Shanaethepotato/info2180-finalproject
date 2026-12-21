<?php
require_once __DIR__ . '/../includes/auth.php';
requires_login();
require_once __DIR__ . '/../includes/db.php';
header('Cache-Control: no-store');

$users = $pdo->query('SELECT id, firstname, lastname FROM Users ORDER BY lastname, firstname')->fetchAll();
?>
<section class="integration-page">
    <div class="page-header"><h1 class="page-title">New Contact</h1></div>
    <form id="contact-form" class="card form-grid" method="POST" action="api/create_contact.php" data-ajax data-reset>
        <div id="form-message" class="form-message" role="status"></div>
        <label>Title
            <select name="title" required>
                <option value="">Choose a title</option>
                <?php foreach (['Mr.', 'Mrs.', 'Ms.', 'Dr.', 'Prof.', 'Miss'] as $title): ?>
                    <option value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select>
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
            <input name="telephone" type="tel" required maxlength="20">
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
                        <?= htmlspecialchars($user['firstname'] . ' ' . $user['lastname'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <div class="form-actions"><button type="submit" class="btn btn-primary">Save</button></div>
    </form>
</section>
