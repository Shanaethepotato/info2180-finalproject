<?php
require_once __DIR__ . '/../includes/auth.php';

if (($_SESSION['role'] ?? '') !== 'Admin') {
    http_response_code(403);
    echo '<p class="message error">Admin access required.</p>';
    exit;
}
?>
<div class="page-header">
    <h1 class="page-title">Users</h1>
    <button type="button" id="add-user-btn" class="btn btn-primary">+ Add User</button>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr><th>Name</th><th>Email</th><th>Role</th><th>Created</th></tr>
        </thead>
        <tbody id="users-body">
            <tr><td colspan="4">Loading…</td></tr>
        </tbody>
    </table>
</div>