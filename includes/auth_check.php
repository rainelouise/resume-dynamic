<?php
require_once __DIR__ . '/../classes/Auth.php';

$auth = new Auth();

if (!$auth->isLoggedIn()) {
    header('Location: ../admin/login.php');
    exit;
}