<?php

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

/**
 * Mendelsons API Test Runner - PHP Version
 * 
 * This script provides command-line testing of the Mendelsons API
 * integration. It can be run from the terminal for automated testing.
 * 
 * Usage: php test-runner.php [test_name]
 * 
 * Available tests:
 * - auth: Test authentication
 * - client: Test client creation
 * - signature: Test signature upload
 * - action: Test action trigger
 * - workflow: Test complete workflow
 * - all: Run all tests
 */

require_once 'mendelsons-api.php';

class MendelsonsAPITestRunner {
    
    private $api;
    private $testClientId = null;
    private $testSignature = null;
    private $results = [];
    
    public function __construct() {
        $this->api = new MendelsonsAPI();
        $this->generateTestData();
    }
    
    /**
     * Generate test data
     */
    private function generateTestData() {
        $this->testSignature = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==';
    }
    
    /**
     * Get test client data
     */
    private function getTestClientData() {
        return [
            'firstName' => 'Test' . rand(1000, 9999),
            'lastName' => 'User' . rand(1000, 9999),
            'email' => 'test' . rand(1000, 9999) . '@example.com',
            'mobile' => '07' . rand(10000000, 99999999),
            'dateOfBirth' => '1990-01-01',
            'address1' => '123 Test Street',
            'town' => 'Test Town',
            'county' => 'Test County',
            'postcode' => 'TE1 1ST',
            'title' => 'Mr',
            'MarketingSourceId' => 88
        ];
    }
    
    /**
     * Log test result
     */
    private function logResult($testName, $success, $message, $data = null) {
        $result = [
            'test' => $testName,
            'success' => $success,
            'message' => $message,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        if ($data !== null) {
            $result['data'] = $data;
        }
        
        $this->results[] = $result;
        
        $status = $success ? '✅ PASS' : '❌ FAIL';
        echo sprintf("[%s] %s: %s\n", $status, $testName, $message);
        
        if ($data && is_array($data)) {
            echo "Data: " . json_encode($data, JSON_PRETTY_PRINT) . "\n";
        }
        echo "\n";
    }
    
    /**
     * Test authentication
     */
    public function testAuth() {
        echo "=== Testing Authentication ===\n";
        
        try {
            $token = $this->api->authenticate();
            $this->logResult('Authentication', true, 'Token received: ' . substr($token, 0, 20) . '...', ['token_length' => strlen($token)]);
            return true;
        } catch (Exception $e) {
            $this->logResult('Authentication', false, 'Failed: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Test client creation
     */
    public function testClientCreation() {
        echo "=== Testing Client Creation ===\n";
        
        try {
            $clientData = $this->getTestClientData();
            $client = $this->api->createClient($clientData);
            
            $this->testClientId = $client['id'] ?? $client['clientId'] ?? null;
            
            if ($this->testClientId) {
                $this->logResult('Client Creation', true, 'Client created with ID: ' . $this->testClientId, $client);
                return true;
            } else {
                $this->logResult('Client Creation', false, 'No client ID returned', $client);
                return false;
            }
        } catch (Exception $e) {
            $this->logResult('Client Creation', false, 'Failed: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Test signature upload
     */
    public function testSignatureUpload() {
        echo "=== Testing Signature Upload ===\n";
        
        if (!$this->testClientId) {
            $this->logResult('Signature Upload', false, 'No client ID available - run client creation test first');
            return false;
        }
        
        try {
            $result = $this->api->uploadSignature($this->testClientId, $this->testClientId, $this->testSignature);
            $this->logResult('Signature Upload', true, 'Signature uploaded successfully', $result);
            return true;
        } catch (Exception $e) {
            $this->logResult('Signature Upload', false, 'Failed: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Test action trigger
     */
    public function testActionTrigger() {
        echo "=== Testing Action Trigger ===\n";
        
        if (!$this->testClientId) {
            $this->logResult('Action Trigger', false, 'No client ID available - run client creation test first');
            return false;
        }
        
        try {
            $result = $this->api->triggerAction($this->testClientId);
            $this->logResult('Action Trigger', true, 'Action triggered successfully', $result);
            return true;
        } catch (Exception $e) {
            $this->logResult('Action Trigger', false, 'Failed: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Test complete workflow
     */
    public function testCompleteWorkflow() {
        echo "=== Testing Complete Workflow ===\n";
        
        try {
            $clientData = $this->getTestClientData();
            $result = $this->api->completeWorkflow($clientData, $this->testSignature);
            
            if ($result['success']) {
                $this->testClientId = $result['clientId'];
                $this->logResult('Complete Workflow', true, $result['message'], $result);
                return true;
            } else {
                $this->logResult('Complete Workflow', false, $result['message'], $result);
                return false;
            }
        } catch (Exception $e) {
            $this->logResult('Complete Workflow', false, 'Failed: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Test IP detection
     */
    public function testIPDetection() {
        echo "=== Testing IP Detection ===\n";
        
        try {
            $ip = $this->api->getClientIP();
            $this->logResult('IP Detection', true, 'IP detected: ' . $ip, ['ip' => $ip]);
            return true;
        } catch (Exception $e) {
            $this->logResult('IP Detection', false, 'Failed: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Run all tests
     */
    public function runAllTests() {
        echo "🧪 Starting Mendelsons API Test Suite\n";
        echo "=====================================\n\n";
        
        $tests = [
            'Authentication' => [$this, 'testAuth'],
            'IP Detection' => [$this, 'testIPDetection'],
            'Client Creation' => [$this, 'testClientCreation'],
            'Signature Upload' => [$this, 'testSignatureUpload'],
            'Action Trigger' => [$this, 'testActionTrigger'],
            'Complete Workflow' => [$this, 'testCompleteWorkflow']
        ];
        
        $passed = 0;
        $total = count($tests);
        
        foreach ($tests as $name => $testMethod) {
            if (call_user_func($testMethod)) {
                $passed++;
            }
        }
        
        echo "=====================================\n";
        echo "📊 Test Results Summary\n";
        echo "=====================================\n";
        echo "Total Tests: $total\n";
        echo "Passed: $passed\n";
        echo "Failed: " . ($total - $passed) . "\n";
        echo "Success Rate: " . round(($passed / $total) * 100, 1) . "%\n\n";
        
        if ($passed === $total) {
            echo "🎉 All tests passed!\n";
        } else {
            echo "⚠️  Some tests failed. Check the output above for details.\n";
        }
        
        return $passed === $total;
    }
    
    /**
     * Get test results as JSON
     */
    public function getResultsAsJson() {
        return json_encode($this->results, JSON_PRETTY_PRINT);
    }
    
    /**
     * Save results to file
     */
    public function saveResultsToFile($filename = 'test-results.json') {
        file_put_contents($filename, $this->getResultsAsJson());
        echo "📄 Test results saved to: $filename\n";
    }
}

// Command line interface
if (php_sapi_name() === 'cli') {
    $testName = $argv[1] ?? 'all';
    
    $runner = new MendelsonsAPITestRunner();
    
    switch ($testName) {
        case 'auth':
            $runner->testAuth();
            break;
        case 'client':
            $runner->testClientCreation();
            break;
        case 'signature':
            $runner->testSignatureUpload();
            break;
        case 'action':
            $runner->testActionTrigger();
            break;
        case 'workflow':
            $runner->testCompleteWorkflow();
            break;
        case 'ip':
            $runner->testIPDetection();
            break;
        case 'all':
        default:
            $runner->runAllTests();
            $runner->saveResultsToFile();
            break;
    }
    
    echo "\n";
} else {
    // Web interface
    echo "This script is designed to be run from the command line.\n";
    echo "Usage: php test-runner.php [test_name]\n";
    echo "Available tests: auth, client, signature, action, workflow, ip, all\n";
}
