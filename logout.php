<?php
require_once 'config.php';
require_once 'auth.php';

logout();

header('Location: ' . BASE_URL . '/login.php');
exit;
?>