<?php
// views/add_user.php - New User form (admin only). HTML fragment loaded into #content by js/app.js
require_once __DIR__ . '/../includes/auth.php';
requires_admin();
header('Cache-Control: no-store');
?>
<div class="page-header">
    <h1 class="page-title">New User</h1>
</div>

<form class="card form-grid" data-ajax data-reset action="api/add_user.php" method="post" novalidate>
    <div class="form-message" style="grid-column: 1 / -1;"></div>

    <label>First Name
        <input type="text" name="firstname" placeholder="Jane" maxlength="100" required>
    </label>
    <label>Last Name
        <input type="text" name="lastname" placeholder="Doe" maxlength="100" required>
    </label>
    <label>Email
        <input type="email" name="email" placeholder="something@example.com" maxlength="255" required>
    </label>
    <label>Password
        <input type="password" name="password" autocomplete="new-password" required>
        <small>At least 8 characters, with a number, a letter and a capital letter.</small>
    </label>
    <label>Role
        <select name="role">
            <option value="Member" selected>Member</option>
            <option value="Admin">Admin</option>
        </select>
    </label>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Save</button>
    </div>
</form>
