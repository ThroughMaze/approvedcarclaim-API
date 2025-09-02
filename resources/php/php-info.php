<?php

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

/**
 * PHP Info and Error Testing
 * 
 * This file helps debug PHP configuration and shows any errors
 * that might be preventing the Mendelsons API from working.
 */

echo "<h1>PHP Configuration and Error Testing</h1>";

echo "<h2>PHP Version</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";

echo "<h2>Required Extensions</h2>";
$required_extensions = ['curl', 'json', 'openssl'];
foreach ($required_extensions as $ext) {
    $status = extension_loaded($ext) ? '✅ Loaded' : '❌ Missing';
    echo "<p>$ext: $status</p>";
}

echo "<h2>Error Reporting Status</h2>";
echo "<p>Display Errors: " . (ini_get('display_errors') ? 'Enabled' : 'Disabled') . "</p>";
echo "<p>Error Reporting Level: " . error_reporting() . "</p>";

echo "<h2>Test Basic PHP Functionality</h2>";

// Test JSON encoding
try {
    $test_data = ['test' => 'value', 'number' => 123];
    $json = json_encode($test_data);
    echo "<p>✅ JSON encoding works: $json</p>";
} catch (Exception $e) {
    echo "<p>❌ JSON encoding failed: " . $e->getMessage() . "</p>";
}

// Test cURL availability
if (function_exists('curl_init')) {
    echo "<p>✅ cURL functions available</p>";
} else {
    echo "<p>❌ cURL functions not available</p>";
}

echo "<h2>Test Mendelsons API Class Loading</h2>";
try {
    require_once 'mendelsons-api.php';
    echo "<p>✅ MendelsonsAPI class loaded successfully</p>";
    
    // Test instantiation
    $api = new MendelsonsAPI();
    echo "<p>✅ MendelsonsAPI instance created successfully</p>";
    
} catch (Exception $e) {
    echo "<p>❌ Error loading MendelsonsAPI: " . $e->getMessage() . "</p>";
    echo "<p>Stack trace:</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

echo "<h2>Test Network Connectivity</h2>";
try {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://agentapi.mendelsons.co.uk');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_NOBODY, true); // HEAD request only
    
    $result = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        echo "<p>❌ Network error: $error</p>";
    } else {
        echo "<p>✅ Network connectivity to Mendelsons API: HTTP $http_code</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Network test failed: " . $e->getMessage() . "</p>";
}

echo "<h2>PHP Configuration (php.ini settings)</h2>";
$important_settings = [
    'allow_url_fopen',
    'allow_url_include',
    'max_execution_time',
    'memory_limit',
    'upload_max_filesize',
    'post_max_size',
    'default_socket_timeout'
];

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Setting</th><th>Value</th></tr>";
foreach ($important_settings as $setting) {
    $value = ini_get($setting);
    echo "<tr><td>$setting</td><td>$value</td></tr>";
}
echo "</table>";

echo "<h2>Error Log Location</h2>";
echo "<p>Error Log: " . ini_get('error_log') . "</p>";
echo "<p>Log Errors: " . (ini_get('log_errors') ? 'Enabled' : 'Disabled') . "</p>";

echo "<h2>Test Error Generation</h2>";
echo "<p>Testing error display (this should show an error below):</p>";

// Generate a test error
try {
    $undefined_variable = $non_existent_variable;
    echo "<p>This line should not be reached</p>";
} catch (Exception $e) {
    echo "<p>Caught exception: " . $e->getMessage() . "</p>";
}

// Generate a warning
$test_array = ['key' => 'value'];
$warning_test = $test_array['non_existent_key'];

echo "<p><strong>If you can see this message and any errors above, PHP error reporting is working correctly.</strong></p>";

echo "<hr>";
echo "<p><a href='../api-test-php.html'>← Back to API Test Page</a></p>";
echo "<p><a href='test-endpoints.php?action=testConnection'>Test API Connection</a></p>";
?>
