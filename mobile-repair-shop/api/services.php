<?php
/**
 * Services API Endpoint
 * Handles CRUD operations for repair services
 */

require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Get all services or single service
        try {
            if (isset($_GET['id'])) {
                $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ? AND is_active = 1");
                $stmt->execute([$_GET['id']]);
                $service = $stmt->fetch();
                
                if ($service) {
                    sendResponse(true, $service);
                } else {
                    sendResponse(false, null, 'Service not found', 404);
                }
            } else {
                $stmt = $pdo->query("
                    SELECT * FROM services 
                    WHERE is_active = 1 
                    ORDER BY display_order ASC, id ASC
                ");
                $services = $stmt->fetchAll();
                sendResponse(true, $services);
            }
        } catch (PDOException $e) {
            sendResponse(false, null, 'Failed to fetch services', 500);
        }
        break;
        
    case 'POST':
        // Create new service (admin only)
        requireAdmin();
        
        $input = json_decode(file_get_contents('php://input'), true);
        $required = ['name', 'description'];
        $missing = validateRequired($input, $required);
        
        if (!empty($missing)) {
            sendResponse(false, null, 'Missing required fields', 400);
        }
        
        try {
            $stmt = $pdo->prepare("
                INSERT INTO services 
                (name, description, brands_supported, price_from, repair_time, is_active, display_order) 
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                sanitizeInput($input['name']),
                sanitizeInput($input['description']),
                sanitizeInput($input['brands_supported'] ?? ''),
                $input['price_from'] ?? null,
                sanitizeInput($input['repair_time'] ?? ''),
                $input['is_active'] ?? 1,
                $input['display_order'] ?? 0
            ]);
            
            sendResponse(true, ['id' => $pdo->lastInsertId()], 'Service created successfully');
        } catch (PDOException $e) {
            sendResponse(false, null, 'Failed to create service', 500);
        }
        break;
        
    case 'PUT':
        // Update service (admin only)
        requireAdmin();
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['id'])) {
            sendResponse(false, null, 'Service ID required', 400);
        }
        
        try {
            $updates = [];
            $params = [];
            
            $allowedFields = ['name', 'description', 'brands_supported', 'price_from', 'repair_time', 'is_active', 'display_order'];
            
            foreach ($allowedFields as $field) {
                if (isset($input[$field])) {
                    $updates[] = "$field = ?";
                    $params[] = in_array($field, ['name', 'description', 'brands_supported', 'repair_time']) 
                        ? sanitizeInput($input[$field]) 
                        : $input[$field];
                }
            }
            
            if (empty($updates)) {
                sendResponse(false, null, 'No fields to update', 400);
            }
            
            $params[] = $input['id'];
            
            $stmt = $pdo->prepare("
                UPDATE services 
                SET " . implode(', ', $updates) . " 
                WHERE id = ?
            ");
            
            $stmt->execute($params);
            sendResponse(true, null, 'Service updated successfully');
        } catch (PDOException $e) {
            sendResponse(false, null, 'Failed to update service', 500);
        }
        break;
        
    case 'DELETE':
        // Delete service (admin only)
        requireAdmin();
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['id'])) {
            sendResponse(false, null, 'Service ID required', 400);
        }
        
        try {
            $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
            $stmt->execute([$input['id']]);
            sendResponse(true, null, 'Service deleted successfully');
        } catch (PDOException $e) {
            sendResponse(false, null, 'Failed to delete service', 500);
        }
        break;
        
    default:
        sendResponse(false, null, 'Method not allowed', 405);
}
?>
