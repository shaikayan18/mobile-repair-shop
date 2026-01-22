<?php
/**
 * Authentication API Endpoint
 * Handles admin login and logout
 */

require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $input['action'] ?? '';
    
    if ($action === 'login') {
        // Admin login
        $required = ['username', 'password'];
        $missing = validateRequired($input, $required);
        
        if (!empty($missing)) {
            sendResponse(false, null, 'Missing required fields', 400);
        }
        
        $username = sanitizeInput($input['username']);
        $password = $input['password'];
        
        try {
            $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();
            
            if ($admin && password_verify($password, $admin['password'])) {
                // Set session
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_logged_in'] = true;
                
                sendResponse(true, [
                    'id' => $admin['id'],
                    'username' => $admin['username'],
                    'email' => $admin['email']
                ], 'Login successful');
            } else {
                sendResponse(false, null, 'Invalid username or password', 401);
            }
        } catch (PDOException $e) {
            sendResponse(false, null, 'Login failed', 500);
        }
        
    } elseif ($action === 'logout') {
        // Admin logout
        session_destroy();
        sendResponse(true, null, 'Logout successful');
        
    } elseif ($action === 'check') {
        // Check if admin is logged in
        if (isAdmin()) {
            sendResponse(true, [
                'logged_in' => true,
                'username' => $_SESSION['admin_username']
            ]);
        } else {
            sendResponse(false, ['logged_in' => false], 'Not logged in');
        }
        
    } else {
        sendResponse(false, null, 'Invalid action', 400);
    }
} else {
    sendResponse(false, null, 'Method not allowed', 405);
}
?>
