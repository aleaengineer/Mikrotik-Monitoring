<?php
require_once 'config.php';
require_once 'functions.php';
require_once 'auth.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $theme = $input['theme'] ?? 'light';
    
    if (!in_array($theme, ['light', 'dark'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid theme']);
        exit;
    }
    
    $userId = $_SESSION['user_id'];
    
    try {
        setUserTheme($userId, $theme);
        $_SESSION['theme'] = $theme;
        
        echo json_encode(['success' => true, 'theme' => $theme]);
    } catch (Exception $e) {
        error_log("Theme save error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Failed to save theme']);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>