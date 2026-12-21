<?php
// Every other screen is loaded into <main id="content"> by js/app.js.
require_once __DIR__ . '/includes/helpers.php';

if (!is_logged_in()) {
    header('Location: index.php');
    exit;
}
$fullName = $_SESSION['name'] ?? trim(($_SESSION['firstname'] ?? '') . ' ' . ($_SESSION['lastname'] ?? ''));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dolphin CRM</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/view-contacts.css">
</head>
<body>
    <header class="topbar">
        <span class="brand">🐬 Dolphin CRM</span>
        <span class="topbar-user"><?= e($fullName) ?> (<?= e($_SESSION['role'] ?? '') ?>)</span>
    </header>

    <div class="layout">
        <nav class="sidebar" id="sidebar">
            <a href="views/home.php" data-page="views/home.php" class="nav-link active">🏚️ Home</a>
            <a href="views/new_contact.php" data-page="views/new_contact.php" class="nav-link">👤 New Contact</a>
            <?php if (is_admin()): ?>
                <a href="views/users.php" data-page="views/users.php" class="nav-link">👥 Users</a>
            <?php endif; ?>
            <hr>
            <a href="api/logout.php" id="logout-link" class="nav-link">➜] Logout</a>
        </nav>

        <main id="content" aria-live="polite">
            <p class="loading">Loading…</p>
        </main>
    </div>

    <script src="js/app.js"></script>
    <script src="js/dashboard.js"></script>
    <script src="js/contact-details.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            loadPage('views/home.php');
        });
    </script>
</body>
</html>