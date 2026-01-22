<?php
/**
 * Mobiles API Endpoint
 * Handles CRUD operations for mobile sales listings
 */

require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        try {
            if (isset($_GET['id'])) {
                $stmt = $pdo->prepare("SELECT * FROM mobiles WHERE id = ? AND is_available = 1");
                $stmt->execute([$_GET['id']]);
                $mobile = $stmt->fetch();
                
                if ($mobile) {
                    sendResponse(true, $mobile);
                } else {
                    sendResponse(false, null, 'Mobile not found', 404);
                }
            } elseif (isset($_GET['brand'])) {
                $stmt = $pdo->prepare("
                    SELECT * FROM mobiles 
                    WHERE brand = ? AND is_available = 1 
                    ORDER BY created_at DESC
                ");
                $stmt->execute([sanitizeInput($_GET['brand'])]);
                $mobiles = $stmt->fetchAll();
                sendResponse(true, $mobiles);
            } else {
                $stmt = $pdo->query("
                    SELECT * FROM mobiles 
                    WHERE is_available = 1 
                    ORDER BY created_at DESC
                ");
                $mobiles = $stmt->fetchAll();
                sendResponse(true, $mobiles);
            }
        } catch (PDOException $e) {
            sendResponse(false, null, 'Failed to fetch mobiles', 500);
        }
        break;
        
    case 'POST':
        requireAdmin();
        
        $input = json_decode(file_get_contents('php://input'), true);
        $required = ['brand', 'model'];
        $missing = validateRequired($input, $required);
        
        if (!empty($missing)) {
            sendResponse(false, null, 'Missing required fields', 400);
        }
        
        try {
            $stmt = $pdo->prepare("
                INSERT INTO mobiles 
                (brand, model, condition, price, description, is_available) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                sanitizeInput($input['brand']),
                sanitizeInput($input['model']),
                $input['condition'] ?? 'new',
                $input['price'] ?? null,
                sanitizeInput($input['description'] ?? ''),
                $input['is_available'] ?? 1
            ]);
            
            sendResponse(true, ['id' => $pdo->lastInsertId()], 'Mobile listing created successfully');
        } catch (PDOException $e) {
            sendResponse(false, null, 'Failed to create mobile listing', 500);
        }
        break;
        
    case 'PUT':
        requireAdmin();
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['id'])) {
            sendResponse(false, null, 'Mobile ID required', 400);
        }
        
        try {
            $updates = [];
            $params = [];
            
            $allowedFields = ['brand', 'model', 'condition', 'price', 'description', 'is_available'];
            
            foreach ($allowedFields as $field) {
                if (isset($input[$field])) {
                    $updates[] = "$field = ?";
                    $params[] = in_array($field, ['brand', 'model', 'description']) 
                        ? sanitizeInput($input[$field]) 
                        : $input[$field];
                }
            }
            
            if (empty($updates)) {
                sendResponse(false, null, 'No fields to update', 400);
            }
            
            $params[] = $input['id'];
            
            $stmt = $pdo->prepare("
                UPDATE mobiles 
                SET " . implode(', ', $updates) . " 
                WHERE id = ?
            ");
            
            $stmt->execute($params);
            sendResponse(true, null, 'Mobile listing updated successfully');
        } catch (PDOException $e) {
            sendResponse(false, null, 'Failed to update mobile listing', 500);
        }
        break;
        
    case 'DELETE':
        requireAdmin();
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['id'])) {
            sendResponse(false, null, 'Mobile ID required', 400);
        }
        
        try {
            $stmt = $pdo->prepare("DELETE FROM mobiles WHERE id = ?");
            $stmt->execute([$input['id']]);
            sendResponse(true, null, 'Mobile listing deleted successfully');
        } catch (PDOException $e) {
            sendResponse(false, null, 'Failed to delete mobile listing', 500);
        }
        break;
        
    default:
        sendResponse(false, null, 'Method not allowed', 405);
}
?>
