<?php

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

/**
 * Test Endpoints for Mendelsons API - PHP Version
 * 
 * This file provides AJAX endpoints for testing the Mendelsons API
 * integration through the web interface.
 */

// Set content type to JSON
header('Content-Type: application/json');

// Enable CORS for local testing
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Include the Mendelsons API class
require_once 'mendelsons-api.php';

/**
 * Send JSON response
 */
function sendResponse($success, $data = null, $message = '', $error = '', $clientId = null) {
    $response = [
        'success' => $success,
        'message' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    if ($error) {
        $response['error'] = $error;
    }
    
    if ($clientId !== null) {
        $response['clientId'] = $clientId;
    }
    
    echo json_encode($response, JSON_PRETTY_PRINT);
    exit();
}

/**
 * Get request data from POST body
 */
function getRequestData() {
    $input = file_get_contents('php://input');
    if ($input) {
        return json_decode($input, true);
    }
    
    // Fallback to form data
    if (isset($_POST['data'])) {
        return json_decode($_POST['data'], true);
    }
    
    return null;
}

// Get the action from URL parameter
$action = $_GET['action'] ?? '';

try {
    // Initialize the API
    $api = new MendelsonsAPI();
    
    switch ($action) {
        case 'auth':
            // Test authentication
            $token = $api->authenticate();
            sendResponse(true, ['token' => $token], 'Authentication successful');
            break;
            
        case 'createClient':
            // Test client creation
            $data = getRequestData();
            if (!$data) {
                sendResponse(false, null, 'No client data provided', 'Missing client data');
            }
            
            $client = $api->createClient($data);
            $clientId = $client['id'] ?? $client['clientId'] ?? null;
            
            sendResponse(true, $client, 'Client created successfully', '', $clientId);
            break;
            
        case 'uploadSignature':
            // Test signature upload
            $data = getRequestData();
            if (!$data || !isset($data['clientId']) || !isset($data['signatureData'])) {
                sendResponse(false, null, 'Missing required signature data', 'clientId and signatureData are required');
            }
            
            $result = $api->uploadSignature(
                $data['clientId'],
                $data['clientContactId'] ?? $data['clientId'],
                $data['signatureData'],
                $data['fileName'] ?? 'signature.png'
            );
            
            sendResponse(true, $result, 'Signature uploaded successfully');
            break;
            
        case 'triggerAction':
            // Test action trigger
            $data = getRequestData();
            if (!$data || !isset($data['clientId'])) {
                sendResponse(false, null, 'Missing client ID', 'clientId is required');
            }
            
            $result = $api->triggerAction($data['clientId']);
            sendResponse(true, $result, 'Action triggered successfully');
            break;
            
        case 'completeWorkflow':
            // Test complete workflow
            $data = getRequestData();
            if (!$data || !isset($data['clientData']) || !isset($data['signatureData'])) {
                sendResponse(false, null, 'Missing workflow data', 'clientData and signatureData are required');
            }
            
            $result = $api->completeWorkflow($data['clientData'], $data['signatureData']);
            
            if ($result['success']) {
                sendResponse(true, $result, $result['message'], '', $result['clientId']);
            } else {
                sendResponse(false, $result, $result['message'], $result['error']);
            }
            break;
            
        case 'getClientIP':
            // Test IP detection
            $ip = $api->getClientIP();
            sendResponse(true, ['ip' => $ip], 'IP address retrieved successfully');
            break;
            
        case 'testConnection':
            // Test basic connection
            try {
                $token = $api->authenticate();
                sendResponse(true, ['connected' => true, 'token' => substr($token, 0, 20) . '...'], 'Connection test successful');
            } catch (Exception $e) {
                sendResponse(false, ['connected' => false], 'Connection test failed', $e->getMessage());
            }
            break;
            
        default:
            sendResponse(false, null, 'Invalid action', 'Unknown action: ' . $action);
            break;
    }
    
} catch (Exception $e) {
    // Log the error
    error_log('Test endpoint error: ' . $e->getMessage());
    
    // Send error response
    sendResponse(false, null, 'Server error occurred', $e->getMessage());
}

/**
 * Enhanced sendResponse function with clientId support
 */
function sendResponse($success, $data = null, $message = '', $error = '', $clientId = null) {
    $response = [
        'success' => $success,
        'message' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    if ($error) {
        $response['error'] = $error;
    }
    
    if ($clientId !== null) {
        $response['clientId'] = $clientId;
    }
    
    echo json_encode($response, JSON_PRETTY_PRINT);
    exit();
}
