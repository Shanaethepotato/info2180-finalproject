<?php
require_once __DIR__ . '/../includes/auth.php';
requires_admin();
header('Cache-Control: no-store');
?>
<section class="integration-page">
    <div class="page-header">
        <h1 class="page-title">New User</h1>
        <a href="views/users.php" data-page="views/users.php">Back to Users</a>
    </div>
    <form id="add-user-form" class="card form-grid" method="POST" action="api/add_user.php" data-ajax data-reset>
        <div class="form-message" role="status"></div>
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
            <input type="password" name="password" autocomplete="new-password" minlength="8" required>
            <small>At least 8 characters, including a number and a capital letter.</small>
        </label>
        <label>Role
            <select name="role">
                <option value="Member" selected>Member</option>
                <option value="Admin">Admin</option>
            </select>
        </label>
        <div class="form-actions"><button type="submit" class="btn btn-primary">Save</button></div>
    </form>
</section>
