<?php
require_once __DIR__ . '/../includes/auth.php';

header('Cache-Control: no-store');
requires_login();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    respond(false, 'Only GET requests are allowed.');
}

$filter = $_GET['filter'] ?? 'all';

if (!is_string($filter) || !in_array($filter, ['all', 'sales', 'support', 'assigned'], true)) {
    http_response_code(400);
    respond(false, 'Invalid contact filter.');
}

try {
    // config.php on the dev branch already provides a shared PDO connection.
    require_once __DIR__ . '/../config.php';
    $pdo = get_db();

    $sql = 'SELECT id, title, firstname, lastname, email, company, type FROM Contacts';
    $params = [];

    // Only the selected filter changes the WHERE clause.
    // The actual values go into a prepared statement.
    switch ($filter) {
        case 'sales':
            $sql .= ' WHERE type = :type';
            $params['type'] = 'Sales Lead';
            break;
        case 'support':
            $sql .= ' WHERE type = :type';
            $params['type'] = 'Support';
            break;
        case 'assigned':
            $sql .= ' WHERE assigned_to = :user_id';
            $params['user_id'] = (int) $_SESSION['user_id'];
            break;
    }

    $sql .= ' ORDER BY id DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $contacts = $stmt->fetchAll();

    respond(true, 'Contacts loaded successfully.', $contacts);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    respond(false, 'Unable to load contacts. Please try again.');
}
