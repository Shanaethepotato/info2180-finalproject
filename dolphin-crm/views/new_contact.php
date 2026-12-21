<?php
// views/new_contact.php - HTML fragment loaded into #content by js/app.js
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requires_login();
header('Cache-Control: no-store');

$users = $pdo->query('SELECT id, firstname, lastname FROM Users ORDER BY lastname, firstname')->fetchAll();
$titles = ['Mr', 'Mrs', 'Ms', 'Dr', 'Prof'];
?>
<div class="page-header">
    <h1>New Contact</h1>
</div>

<form class="card form-grid" data-ajax data-reset action="api/create-contact.php" method="post" novalidate>
    <div class="form-message" style="grid-column: 1 / -1;"></div>

    <div class="form-field full">
        <label for="nc-title">Title</label>
        <select id="nc-title" name="title" required>
            <?php foreach ($titles as $t): ?>
                <option value="<?= htmlspecialchars($t) ?>"><?= htmlspecialchars($t) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-field">
        <label for="nc-firstname">First Name</label>
        <input type="text" id="nc-firstname" name="firstname" placeholder="Jane" maxlength="100" required>
    </div>
    <div class="form-field">
        <label for="nc-lastname">Last Name</label>
        <input type="text" id="nc-lastname" name="lastname" placeholder="Doe" maxlength="100" required>
    </div>

    <div class="form-field">
        <label for="nc-email">Email</label>
        <input type="email" id="nc-email" name="email" placeholder="something@example.com" maxlength="255" required>
    </div>
    <div class="form-field">
        <label for="nc-telephone">Telephone</label>
        <input type="tel" id="nc-telephone" name="telephone" maxlength="20" required>
    </div>

    <div class="form-field">
        <label for="nc-company">Company</label>
        <input type="text" id="nc-company" name="company" maxlength="150" required>
    </div>
    <div class="form-field">
        <label for="nc-type">Type</label>
        <select id="nc-type" name="type" required>
            <option value="Sales Lead">Sales Lead</option>
            <option value="Support">Support</option>
        </select>
    </div>

    <div class="form-field">
        <label for="nc-assigned">Assigned To</label>
        <select id="nc-assigned" name="assigned_to" required>
            <?php foreach ($users as $user): ?>
                <option value="<?= (int) $user['id'] ?>">
                    <?= htmlspecialchars($user['firstname'] . ' ' . $user['lastname']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn">Save</button>
    </div>
</form>
