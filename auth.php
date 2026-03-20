<?php
require_once 'config.php';
require_once 'functions.php';

function login($username, $password) {
    global $pdo;
    
    $username = sanitizeInput($username);
    
    $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['login_time'] = time();
        $_SESSION['theme'] = getUserTheme($user['id']);
        
        $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        $stmt->execute([$user['id']]);
        
        return true;
    }
    
    return false;
}

function logout() {
    $_SESSION = [];
    
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
    
    session_destroy();
}

function checkAuth() {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
    
    if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > 3600)) {
        logout();
        header('Location: ' . BASE_URL . '/login.php?timeout=1');
        exit;
    }
    
    $_SESSION['login_time'] = time();
}

function isSessionValid() {
    return isLoggedIn() && (!isset($_SESSION['login_time']) || (time() - $_SESSION['login_time'] <= 3600));
}

function changePassword($userId, $currentPassword, $newPassword) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($currentPassword, $user['password'])) {
        $newHash = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        return $stmt->execute([$newHash, $userId]);
    }
    
    return false;
}

function createUser($username, $password) {
    global $pdo;
    
    $username = sanitizeInput($username);
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    
    if ($stmt->fetch()) {
        return false;
    }
    
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    return $stmt->execute([$username, $hash]);
}

function deleteUser($userId) {
    global $pdo;
    
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND id != 1");
    return $stmt->execute([$userId]);
}

function getAllUsers() {
    global $pdo;
    
    $stmt = $pdo->query("SELECT id, username, created_at FROM users ORDER BY created_at DESC");
    return $stmt->fetchAll();
}
?>