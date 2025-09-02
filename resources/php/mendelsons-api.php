<?php

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

/**
 * Mendelsons API Integration - PHP Version
 * 
 * This class provides PHP methods to interact with the Mendelsons API
 * for client creation, signature upload, and action triggering.
 */
class MendelsonsAPI {
    
    private $baseURL;
    private $legacyURL;
    private $qLegalURL;
    private $token;
    private $username;
    private $password;
    
    public function __construct() {
        $this->baseURL = 'https://agentapi.mendelsons.co.uk';
        $this->legacyURL = 'https://webapix.mendelsons.co.uk';
        $this->qLegalURL = 'https://agentapi.q-legal.co.uk';
        $this->token = null;
        $this->username = 'naass';
        $this->password = 's7ImN\'lY65$h';
    }
    
    /**
     * Get authentication token
     * 
     * @return string The authentication token
     * @throws Exception If authentication fails
     */
    public function authenticate() {
        try {
            $url = $this->legacyURL . '/auth/customer';
            
            $data = json_encode([
                'username' => $this->username,
                'password' => $this->password
            ]);
            
            $response = $this->makeRequest('POST', $url, $data, [
                'Content-Type: application/json'
            ]);
            
            if (!$response['success']) {
                throw new Exception('Authentication failed: ' . $response['http_code']);
            }
            
            $responseData = json_decode($response['body'], true);
            $this->token = $responseData['data']['token'] ?? $responseData['data']['token'] ?? null;
            
            if (!$this->token) {
                throw new Exception('No token received from authentication response');
            }
            
            error_log('Authentication successful');
            return $this->token;
            
        } catch (Exception $e) {
            error_log('Authentication error: ' . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Transform flat client data to nested API structure
     * 
     * @param array $clientData Flat client data array
     * @return array Nested client data structure for API
     */
    private function transformClientData($clientData) {
        // Convert date format if needed
        $dateOfBirth = null;
        if (isset($clientData['dateOfBirth'])) {
            $dateOfBirth = date('c', strtotime($clientData['dateOfBirth'])); // ISO 8601 format
        }
        
        return [
            'clientId' => 2147483647, // Max int value as per API spec
            'niNumber' => $clientData['niNumber'] ?? '',
            'dateOfBirthUTCDateTime' => $dateOfBirth,
            'secondDateOfBirthUTCDateTime' => null,
            'nameDetails' => [
                'title' => $clientData['title'] ?? '',
                'firstName' => $clientData['firstName'] ?? '',
                'lastName' => $clientData['lastName'] ?? '',
                'previousLastName' => $clientData['previousLastName'] ?? '',
                'salutation' => $clientData['salutation'] ?? ''
            ],
            'secondNameDetails' => null,
            'communicationDetails' => [
                'phoneHome' => !empty($clientData['phoneHome']) ? $clientData['phoneHome'] : null,
                'phoneWork' => !empty($clientData['phoneWork']) ? $clientData['phoneWork'] : null,
                'phoneMobile' => $clientData['mobile'] ?? $clientData['phoneMobile'] ?? '',
                'emailAddress' => $clientData['email'] ?? $clientData['emailAddress'] ?? ''
            ],
            'secondCommunicationDetails' => null,
            'address' => [
                'line1' => $clientData['address1'] ?? $clientData['line1'] ?? '',
                'line2' => $clientData['address2'] ?? $clientData['line2'] ?? '',
                'city' => $clientData['town'] ?? $clientData['city'] ?? '',
                'state' => $clientData['county'] ?? $clientData['state'] ?? '',
                'country' => $clientData['country'] ?? 'UK',
                'postcode' => $clientData['postcode'] ?? ''
            ],
            'previousAddress' => null
        ];
    }
    
    /**
     * Create new client
     * 
     * @param array $clientData Client data array
     * @return array Response data
     * @throws Exception If client creation fails
     */
    public function createClient($clientData) {
        if (!$this->token) {
            $this->authenticate();
        }
        
        try {
            // Transform flat client data to nested API structure
            $clientContactDTO = $this->transformClientData($clientData);
            
            $payload = [
                'marketingSourceId' => $clientData['MarketingSourceId'] ?? 88,
                'clientContactDTO' => $clientContactDTO
            ];
            
            $url = $this->legacyURL . '/ext/clients';
            $data = json_encode($payload);
            
            $response = $this->makeRequest('POST', $url, $data, [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->token
            ]);
            
            if (!$response['success']) {
                throw new Exception('Client creation failed: ' . $response['http_code']);
            }
            
            $responseData = json_decode($response['body'], true);
            error_log('Client created successfully: ' . json_encode($responseData));
            
            return $responseData;
            
        } catch (Exception $e) {
            error_log('Client creation error: ' . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Upload signature image
     * 
     * @param int $clientId Client ID
     * @param int $clientContactId Client contact ID
     * @param string $signatureData Base64 encoded signature data
     * @param string $fileName File name (default: signature.png)
     * @return array Response data
     * @throws Exception If signature upload fails
     */
    public function uploadSignature($clientId, $clientContactId, $signatureData, $fileName = 'signature.png') {
        if (!$this->token) {
            $this->authenticate();
        }
        
        try {
            $payload = [
                'clientId' => $clientId,
                'clientContactId' => $clientContactId,
                'ipAddress' => $this->getClientIP(),
                'fileName' => $fileName,
                'contentType' => 'image/png',
                'base64EncodedData' => str_replace('data:image/png;base64,', '', $signatureData)
            ];
            
            $url = $this->legacyURL . '/ext/clients/contact/signature-image/base-64';
            $data = json_encode($payload);
            
            $response = $this->makeRequest('PUT', $url, $data, [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->token
            ]);
            
            if (!$response['success']) {
                var_dump($response);
                die();
                throw new Exception('Signature upload failed: ' . $response['http_code']);
            }
            
            $responseData = json_decode($response['body'], true);
            error_log('Signature uploaded successfully: ' . json_encode($responseData));
            
            return $responseData;
            
        } catch (Exception $e) {
            error_log('Signature upload error: ' . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Trigger post-client action
     * 
     * @param int $clientId Client ID
     * @return array Response data
     * @throws Exception If action trigger fails
     */
    public function triggerAction($clientId) {
        try {
            $payload = [
                'ClientId' => $clientId,
                'ActionTypeId' => 1918,
                'AssignedToUserId' => -1,
                'ScheduledTime' => date('c') // ISO 8601 format
            ];
            
            $requestData = [
                'path' => '/Actions/ScheduleAndRun',
                'method' => 'POST',
                'body' => $payload
            ];
            
            $url = $this->qLegalURL;
            $data = json_encode($requestData);
            
            $response = $this->makeRequest('POST', $url, $data, [
                'Content-Type: application/json'
            ]);
            
            if (!$response['success']) {
                throw new Exception('Action trigger failed: ' . $response['http_code']);
            }
            
            $responseData = json_decode($response['body'], true);
            error_log('Action triggered successfully: ' . json_encode($responseData));
            
            return $responseData;
            
        } catch (Exception $e) {
            error_log('Action trigger error: ' . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Get client IP address
     * 
     * @return string Client IP address
     */
    public function getClientIP() {
        try {
            $response = $this->makeRequest('GET', 'https://api.ipify.org?format=json');
            
            if ($response['success']) {
                $data = json_decode($response['body'], true);
                return $data['ip'] ?? '127.0.0.1';
            }
        } catch (Exception $e) {
            error_log('Could not get IP address: ' . $e->getMessage());
        }
        
        // Fallback to server IP or localhost
        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }
    
    /**
     * Complete workflow: create client, upload signature, trigger action
     * 
     * @param array $clientData Client data array
     * @param string $signatureData Base64 encoded signature data
     * @return array Result array with success status and data
     */
    public function completeWorkflow($clientData, $signatureData) {
        try {
            error_log('Starting Mendelsons API workflow...');
            
            // Step 1: Create client
            $client = $this->createClient($clientData);
            $clientId = $client['data']['clientId'] ?? $client['data']['clientId'] ?? null;
            
            if (!$clientId) {
                throw new Exception('No client ID returned from client creation');
            }

            $contactId = $client['data']['firstClientContact']['contactId'] ?? $client['data']['firstClientContact']['contactId'] ?? null;
            
            // Step 2: Upload signature
            $this->uploadSignature($clientId, $contactId, $signatureData);
            
            // Step 3: Trigger action
            $this->triggerAction($clientId);
            
            error_log('Mendelsons API workflow completed successfully');
            
            return [
                'success' => true,
                'clientId' => $clientId,
                'message' => 'Application submitted successfully'
            ];
            
        } catch (Exception $e) {
            error_log('Workflow failed: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'message' => 'Application submission failed'
            ];
        }
    }
    
    /**
     * Make HTTP request using cURL
     * 
     * @param string $method HTTP method (GET, POST, PUT, etc.)
     * @param string $url Request URL
     * @param string|null $data Request body data
     * @param array $headers Additional headers
     * @return array Response array with success, body, and http_code
     */
    private function makeRequest($method, $url, $data = null, $headers = []) {
        $ch = curl_init();
        
        // Basic cURL options
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_USERAGENT => 'MendelsonsAPI-PHP/1.0'
        ]);
        
        // Set HTTP method
        switch (strtoupper($method)) {
            case 'POST':
                curl_setopt($ch, CURLOPT_POST, true);
                break;
            case 'PUT':
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
                break;
            case 'DELETE':
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
                break;
            case 'GET':
            default:
                // GET is default
                break;
        }
        
        // Set request data
        if ($data !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        }
        
        // Set headers
        if (!empty($headers)) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }
        
        // Execute request
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        
        curl_close($ch);
        
        if ($error) {
            throw new Exception('cURL error: ' . $error);
        }
        
        return [
            'success' => $httpCode >= 200 && $httpCode < 300,
            'body' => $response,
            'http_code' => $httpCode
        ];
    }
}

// Example usage:
/*
$api = new MendelsonsAPI();

// Example client data
$clientData = [
    'firstName' => 'John',
    'lastName' => 'Doe',
    'email' => 'john.doe@example.com',
    'phone' => '1234567890',
    // ... other client fields
];

// Example signature data (base64 encoded)
$signatureData = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==';

// Execute complete workflow
$result = $api->completeWorkflow($clientData, $signatureData);

if ($result['success']) {
    echo "Success: " . $result['message'] . "\n";
    echo "Client ID: " . $result['clientId'] . "\n";
} else {
    echo "Error: " . $result['message'] . "\n";
    echo "Details: " . $result['error'] . "\n";
}
*/
