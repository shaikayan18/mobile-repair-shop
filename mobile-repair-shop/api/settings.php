<?php
/**
 * Settings API Endpoint
 * Handles shop settings management
 */

require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        try {
            if (isset($_GET['key'])) {
                $stmt = $pdo->prepare("SELECT * FROM shop_settings WHERE setting_key = ?");
                $stmt->execute([sanitizeInput($_GET['key'])]);
                $setting = $stmt->fetch();
                
                if ($setting) {
                    sendResponse(true, $setting);
                } else {
                    sendResponse(false, null, 'Setting not found', 404);
                }
            } else {
                $stmt = $pdo->query("SELECT * FROM shop_settings");
                $settings = $stmt->fetchAll();
                
                // Convert to key-value pairs
                $settingsArray = [];
                foreach ($settings as $setting) {
                    $settingsArray[$setting['setting_key']] = $setting['setting_value'];
                }
                
                sendResponse(true, $settingsArray);
            }
        } catch (PDOException $e) {
            sendResponse(false, null, 'Failed to fetch settings', 500);
        }
        break;
        
    case 'PUT':
        requireAdmin();
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['key']) || !isset($input['value'])) {
            sendResponse(false, null, 'Setting key and value required', 400);
        }
        
        try {
            $stmt = $pdo->prepare("
                INSERT INTO shop_settings (setting_key, setting_value) 
                VALUES (?, ?) 
                ON DUPLICATE KEY UPDATE setting_value = ?
            ");
            
            $key = sanitizeInput($input['key']);
            $value = sanitizeInput($input['value']);
            
            $stmt->execute([$key, $value, $value]);
            sendResponse(true, null, 'Setting updated successfully');
        } catch (PDOException $e) {
            sendResponse(false, null, 'Failed to update setting', 500);
        }
        break;
        
    default:
        sendResponse(false, null, 'Method not allowed', 405);
}
?>
