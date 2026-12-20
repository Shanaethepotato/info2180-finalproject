<?php

require_once __DIR__ . '/../includes/auth.php';

if(!isset($_SESSION['user_id'])) {
    respond(false, 'Not logged in.');
}

respond(true,'',[
    'id' =>(int) $_SESSION['user_id'],
    'name'=> $_SESSION['name']??'',
    'role'=> $_SESSION['role']??'Member',
]);