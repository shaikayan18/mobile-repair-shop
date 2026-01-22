<?php
/**
 * Enquiries API Endpoint
 * Handles repair enquiries management
 */

require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        requireAdmin();
        
        try {
            if (isset($_GET['id'])) {
                $stmt = $pdo->prepare("SELECT * FROM repair_enquiries WHERE id = ?");
                $stmt->execute([$_GET['id']]);
                $enquiry = $stmt->fetch();
                
                if ($enquiry) {
                    sendResponse(true, $enquiry);
                } else {
                    sendResponse(false, null, 'Enquiry not found', 404);
                }
            } elseif (isset($_GET['status'])) {
                $stmt = $pdo->prepare("
                    SELECT * FROM repair_enquiries 
                    WHERE status = ? 
                    ORDER BY created_at DESC
                ");
                $stmt->execute([sanitizeInput($_GET['status'])]);
                $enquiries = $stmt->fetchAll();
                sendResponse(true, $enquiries);
            } else {
                $stmt = $pdo->query("
                    SELECT * FROM repair_enquiries 
                    ORDER BY created_at DESC
                ");
                $enquiries = $stmt->fetchAll();
                sendResponse(true, $enquiries);
            }
        } catch (PDOException $e) {
            sendResponse(false, null, 'Failed to fetch enquiries', 500);
        }
        break;
        
    case 'PUT':
        requireAdmin();
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['id'])) {
            sendResponse(false, null, 'Enquiry ID required', 400);
        }
        
        try {
            if (isset($input['status'])) {
                $validStatuses = ['pending', 'in-progress', 'completed', 'cancelled'];
                if (!in_array($input['status'], $validStatuses)) {
                    sendResponse(false, null, 'Invalid status', 400);
                }
                
                $stmt = $pdo->prepare("UPDATE repair_enquiries SET status = ? WHERE id = ?");
                $stmt->execute([$input['status'], $input['id']]);
                sendResponse(true, null, 'Enquiry status updated successfully');
            } else {
                sendResponse(false, null, 'No fields to update', 400);
            }
        } catch (PDOException $e) {
            sendResponse(false, null, 'Failed to update enquiry', 500);
        }
        break;
        
    case 'DELETE':
        requireAdmin();
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['id'])) {
            sendResponse(false, null, 'Enquiry ID required', 400);
        }
        
        try {
            $stmt = $pdo->prepare("DELETE FROM repair_enquiries WHERE id = ?");
            $stmt->execute([$input['id']]);
            sendResponse(true, null, 'Enquiry deleted successfully');
        } catch (PDOException $e) {
            sendResponse(false, null, 'Failed to delete enquiry', 500);
        }
        break;
        
    default:
        sendResponse(false, null, 'Method not allowed', 405);
}
?>
