<?php
require_once __DIR__ . '/includes/auth.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Dolphin CRM</title>
    <link rel="stylesheet" href="css/auth.css">
    <script src="js/auth.js" defer></script>
</head>
<body class="login-page">
    <header class="topbar"><span>🐬 Dolphin CRM</span></header>
    <main class="login-wrap">
        <h1>Login</h1>
        <div id="login-message" class="message" role="alert"></div>
        <form id="login-form" method="POST" action="api/login.php">
            <label for="email">Email address</label>
            <input id="email" type="email" name="email" placeholder="Email address" autocomplete="username" required>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" placeholder="Password" autocomplete="current-password" required>
            <button type="submit" class="btn btn-primary btn-block">Login</button>
        </form>
    </main>
    <footer class="login-footer">Copyright 2026 Dolphin CRM</footer>
</body>
</html>
