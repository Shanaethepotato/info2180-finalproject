<?php
require_once __DIR__ . '/../includes/auth.php';

if (($_SESSION['role'] ?? '') !== 'Admin') {
    http_response_code(403);
    echo '<p class="message error">Admin access required.</p>';
    exit;
}
?>
<h1 class="page-title">New User</h1>

<div id="add-user-message" class="message" role="alert"></div>

<form id="add-user-form" class="card form-grid" novalidate>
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