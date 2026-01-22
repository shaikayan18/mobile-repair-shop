<?php
/**
 * Accessories API Endpoint
 * Handles CRUD operations for accessories
 */

require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        try {
            if (isset($_GET['id'])) {
                $stmt = $pdo->prepare("SELECT * FROM accessories WHERE id = ? AND is_available = 1");
                $stmt->execute([$_GET['id']]);
                $accessory = $stmt->fetch();
                
                if ($accessory) {
                    sendResponse(true, $accessory);
                } else {
                    sendResponse(false, null, 'Accessory not found', 404);
                }
            } elseif (isset($_GET['category'])) {
                $stmt = $pdo->prepare("
                    SELECT * FROM accessories 
                    WHERE category = ? AND is_available = 1 
                    ORDER BY display_order ASC
                ");
                $stmt->execute([sanitizeInput($_GET['category'])]);
                $accessories = $stmt->fetchAll();
                sendResponse(true, $accessories);
            } else {
                $stmt = $pdo->query("
                    SELECT * FROM accessories 
                    WHERE is_available = 1 
                    ORDER BY category, display_order ASC
                ");
                $accessories = $stmt->fetchAll();
                sendResponse(true, $accessories);
            }
        } catch (PDOException $e) {
            sendResponse(false, null, 'Failed to fetch accessories', 500);
        }
        break;
        
    case 'POST':
        requireAdmin();
        
        $input = json_decode(file_get_contents('php://input'), true);
        $required = ['category', 'name'];
        $missing = validateRequired($input, $required);
        
        if (!empty($missing)) {
            sendResponse(false, null, 'Missing required fields', 400);
        }
        
        try {
            $stmt = $pdo->prepare("
                INSERT INTO accessories 
                (category, name, description, price, image_url, is_available, display_order) 
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                sanitizeInput($input['category']),
                sanitizeInput($input['name']),
                sanitizeInput($input['description'] ?? ''),
                $input['price'] ?? null,
                sanitizeInput($input['image_url'] ?? ''),
                $input['is_available'] ?? 1,
                $input['display_order'] ?? 0
            ]);
            
            sendResponse(true, ['id' => $pdo->lastInsertId()], 'Accessory created successfully');
        } catch (PDOException $e) {
            sendResponse(false, null, 'Failed to create accessory', 500);
        }
        break;
        
    case 'PUT':
        requireAdmin();
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['id'])) {
            sendResponse(false, null, 'Accessory ID required', 400);
        }
        
        try {
            $updates = [];
            $params = [];
            
            $allowedFields = ['category', 'name', 'description', 'price', 'image_url', 'is_available', 'display_order'];
            
            foreach ($allowedFields as $field) {
                if (isset($input[$field])) {
                    $updates[] = "$field = ?";
                    $params[] = in_array($field, ['category', 'name', 'description', 'image_url']) 
                        ? sanitizeInput($input[$field]) 
                        : $input[$field];
                }
            }
            
            if (empty($updates)) {
                sendResponse(false, null, 'No fields to update', 400);
            }
            
            $params[] = $input['id'];
            
            $stmt = $pdo->prepare("
                UPDATE accessories 
                SET " . implode(', ', $updates) . " 
                WHERE id = ?
            ");
            
            $stmt->execute($params);
            sendResponse(true, null, 'Accessory updated successfully');
        } catch (PDOException $e) {
            sendResponse(false, null, 'Failed to update accessory', 500);
        }
        break;
        
    case 'DELETE':
        requireAdmin();
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['id'])) {
            sendResponse(false, null, 'Accessory ID required', 400);
        }
        
        try {
            $stmt = $pdo->prepare("DELETE FROM accessories WHERE id = ?");
            $stmt->execute([$input['id']]);
            sendResponse(true, null, 'Accessory deleted successfully');
        } catch (PDOException $e) {
            sendResponse(false, null, 'Failed to delete accessory', 500);
        }
        break;
        
    default:
        sendResponse(false, null, 'Method not allowed', 405);
}
?>
