<?php
/**
 * Repair Booking API Endpoint
 * Handles customer repair booking submissions
 */

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    $required = ['customerName', 'mobileNumber', 'phoneBrand', 'phoneModel', 'issueDescription'];
    $missing = validateRequired($input, $required);
    
    if (!empty($missing)) {
        sendResponse(false, null, 'Missing required fields: ' . implode(', ', $missing), 400);
    }
    
    // Sanitize input
    $customerName = sanitizeInput($input['customerName']);
    $mobileNumber = sanitizeInput($input['mobileNumber']);
    $phoneBrand = sanitizeInput($input['phoneBrand']);
    $phoneModel = sanitizeInput($input['phoneModel']);
    $issueDescription = sanitizeInput($input['issueDescription']);
    
    // Validate mobile number (10 digits)
    if (!preg_match('/^[0-9]{10}$/', $mobileNumber)) {
        sendResponse(false, null, 'Invalid mobile number format', 400);
    }
    
    try {
        // Insert into database
        $stmt = $pdo->prepare("
            INSERT INTO repair_enquiries 
            (customer_name, mobile_number, phone_brand, phone_model, issue_description, status) 
            VALUES (?, ?, ?, ?, ?, 'pending')
        ");
        
        $stmt->execute([
            $customerName,
            $mobileNumber,
            $phoneBrand,
            $phoneModel,
            $issueDescription
        ]);
        
        $enquiryId = $pdo->lastInsertId();
        
        sendResponse(true, [
            'enquiry_id' => $enquiryId
        ], 'Repair request submitted successfully');
        
    } catch (PDOException $e) {
        sendResponse(false, null, 'Failed to submit repair request', 500);
    }
} else {
    sendResponse(false, null, 'Method not allowed', 405);
}
?>
