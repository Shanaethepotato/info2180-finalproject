<?php
require_once(__DIR__ . '/includes/auth.php');

if (isset($_SESSION['user_id'])) {
    header('Location:dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewpoint" content="width=device-width, initail-scale=1">
    <title>Login | Dolphin CRM</title>
    <link rel="stylesheet" href="css/auth.css">
<head>
    <body class="login-page">
        <header class="topbar"><span>Dolphin CRM</span>

        </header>
        <main class="login-wrap">
            <h1>Login</h1>
            <div id="login-message" class="message" role="alert"></div>
            <form id="login-form" novalidate>
                <input type="email" name="email" placeholder="Email address" autocomplete="username" required>
                <input type="password" name="password" placeholder="Password" autocomplete="current-password" required>
                <button type="Submit" class="btn btn-primary btn-block">Login</button>
            </form>
        </main>
        <footer class="login-footer">Copyright &copy; 2026 Dolphin CRM</footer>
        <script src= "js/auth.js"></script>
    </body>
</head>