<?php

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

/**
 * Example usage of MendelsonsAPI PHP class
 * 
 * This file demonstrates how to use the MendelsonsAPI class
 * for various operations including client creation and workflow completion.
 */

require_once 'mendelsons-api.php';

// Initialize the API
$api = new MendelsonsAPI();

// Example 1: Basic client creation
echo "=== Example 1: Basic Client Creation ===\n";

$clientData = [
    'firstName' => 'John',
    'lastName' => 'Doe',
    'email' => 'john.doe@example.com',
    'phone' => '1234567890',
    'address' => [
        'street' => '123 Main Street',
        'city' => 'London',
        'postcode' => 'SW1A 1AA',
        'country' => 'UK'
    ],
    'dateOfBirth' => '1990-01-01',
    'nationalInsuranceNumber' => 'AB123456C'
];

try {
    $client = $api->createClient($clientData);
    echo "Client created successfully!\n";
    echo "Client ID: " . ($client['id'] ?? $client['clientId'] ?? 'Unknown') . "\n";
    echo "Response: " . json_encode($client, JSON_PRETTY_PRINT) . "\n\n";
} catch (Exception $e) {
    echo "Error creating client: " . $e->getMessage() . "\n\n";
}

// Example 2: Complete workflow with signature
echo "=== Example 2: Complete Workflow ===\n";

// More comprehensive client data
$workflowClientData = [
    'firstName' => 'Jane',
    'lastName' => 'Smith',
    'email' => 'jane.smith@example.com',
    'phone' => '0987654321',
    'address' => [
        'street' => '456 Oak Avenue',
        'city' => 'Manchester',
        'postcode' => 'M1 1AA',
        'country' => 'UK'
    ],
    'dateOfBirth' => '1985-05-15',
    'nationalInsuranceNumber' => 'CD789012E',
    'employmentStatus' => 'Employed',
    'annualIncome' => 35000,
    'loanAmount' => 5000,
    'loanPurpose' => 'Debt consolidation'
];

// Example signature data (base64 encoded PNG)
// In a real application, this would come from a signature pad or file upload
$signatureData = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==';

try {
    $result = $api->completeWorkflow($workflowClientData, $signatureData);
    
    if ($result['success']) {
        echo "Workflow completed successfully!\n";
        echo "Message: " . $result['message'] . "\n";
        echo "Client ID: " . $result['clientId'] . "\n";
    } else {
        echo "Workflow failed!\n";
        echo "Message: " . $result['message'] . "\n";
        echo "Error: " . $result['error'] . "\n";
    }
} catch (Exception $e) {
    echo "Exception during workflow: " . $e->getMessage() . "\n";
}

echo "\n=== Example 3: Individual Operations ===\n";

// Example 3: Individual operations (if you need to do them separately)
try {
    // Step 1: Authenticate
    echo "Authenticating...\n";
    $token = $api->authenticate();
    echo "Authentication successful. Token: " . substr($token, 0, 20) . "...\n";
    
    // Step 2: Create client
    echo "Creating client...\n";
    $client = $api->createClient($clientData);
    $clientId = $client['id'] ?? $client['clientId'];
    echo "Client created with ID: " . $clientId . "\n";
    
    // Step 3: Upload signature (if you have one)
    if (!empty($signatureData)) {
        echo "Uploading signature...\n";
        $signatureResult = $api->uploadSignature($clientId, $clientId, $signatureData);
        echo "Signature uploaded successfully.\n";
    }
    
    // Step 4: Trigger action
    echo "Triggering action...\n";
    $actionResult = $api->triggerAction($clientId);
    echo "Action triggered successfully.\n";
    
} catch (Exception $e) {
    echo "Error in individual operations: " . $e->getMessage() . "\n";
}

echo "\n=== Example 4: Error Handling ===\n";

// Example 4: Error handling
try {
    // Try to create a client with invalid data
    $invalidClientData = [
        'firstName' => '', // Empty required field
        'email' => 'invalid-email' // Invalid email format
    ];
    
    $api->createClient($invalidClientData);
    
} catch (Exception $e) {
    echo "Caught expected error: " . $e->getMessage() . "\n";
    echo "This demonstrates proper error handling.\n";
}

echo "\n=== Example 5: IP Address Detection ===\n";

// Example 5: Get client IP
try {
    $ip = $api->getClientIP();
    echo "Detected client IP: " . $ip . "\n";
} catch (Exception $e) {
    echo "Error getting IP: " . $e->getMessage() . "\n";
}

echo "\nAll examples completed!\n";
