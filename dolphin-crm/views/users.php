<?php
// views/users.php - Users list (admin only). HTML fragment loaded into #content by js/app.js
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
requires_admin();
header('Cache-Control: no-store');

$users = $pdo->query(
    'SELECT id, firstname, lastname, email, role, created_at
     FROM Users
     ORDER BY created_at DESC, id DESC'
)->fetchAll();
?>
<div class="page-header">
    <h1 class="page-title">Users</h1>
    <a href="views/add_user.php" data-page="views/add_user.php" class="btn btn-primary">+ Add User</a>
</div>

<?php if (isset($_GET['added'])): ?>
    <div class="message success">User added successfully.</div>
<?php endif; ?>

<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr><th>Name</th><th>Email</th><th>Role</th><th>Created</th></tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($user['firstname'] . ' ' . $user['lastname']) ?></strong></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['role']) ?></td>
                        <td><?= htmlspecialchars($user['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
