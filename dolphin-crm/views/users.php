<?php
require_once __DIR__ . '/../includes/auth.php';
requires_admin();
header('Cache-Control: no-store');
?>
<section class="integration-page">
    <div class="page-header">
        <h1 class="page-title">Users</h1>
        <a href="views/add_user.php" data-page="views/add_user.php" class="btn btn-primary">+ Add User</a>
    </div>
    <div class="card integration-table-wrap">
        <table class="data-table">
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Created</th></tr></thead>
            <tbody id="users-body"><tr><td colspan="4">Loading…</td></tr></tbody>
        </table>
    </div>
</section>
