<?php
require_once 'config.php';
require_once 'auth.php';

if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/dashboard.php');
    exit;
} else {
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}
?>