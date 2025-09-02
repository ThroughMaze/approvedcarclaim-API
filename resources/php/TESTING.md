# Mendelsons API Testing - PHP Version

This document describes the PHP testing implementation for the Mendelsons API integration, providing both web-based and command-line testing capabilities.

## Overview

The PHP testing suite provides three different ways to test the Mendelsons API integration:

1. **Web Interface** (`api-test-php.html`) - Interactive browser-based testing
2. **AJAX Endpoints** (`test-endpoints.php`) - Server-side API endpoints for web testing
3. **Command Line Runner** (`test-runner.php`) - Automated testing from terminal

## Files Structure

```
resources/php/
├── mendelsons-api.php          # Main API class
├── test-endpoints.php          # AJAX endpoints for web testing
├── test-runner.php             # Command-line test runner
├── example-usage.php           # Usage examples
├── README.md                   # API documentation
└── TESTING.md                  # This testing documentation

api-test-php.html               # Web-based test interface
```

## Web Interface Testing

### Accessing the Web Interface

1. Open `api-test-php.html` in your web browser
2. Ensure your web server is running and can execute PHP files
3. The interface will load with all test options available

### Available Tests

The web interface provides the following test options:

#### 1. Authentication Test
- Tests the authentication endpoint
- Verifies token retrieval
- Shows token preview (first 20 characters)

#### 2. Client Creation Test
- Creates a test client with random data
- Displays the returned client ID
- Shows full API response

#### 3. Signature Upload Test
- Uploads a test signature image
- Requires a client ID from step 2
- Shows upload confirmation

#### 4. Action Trigger Test
- Triggers the post-client action
- Requires a client ID from step 2
- Shows action confirmation

#### 5. Complete Workflow Test
- Runs the entire workflow end-to-end
- Creates client, uploads signature, triggers action
- Shows final result

#### 6. Test Data Generation
- Generates random test data
- Updates the displayed test data
- Can be regenerated for each test

### Web Interface Features

- **Real-time Results**: Immediate feedback on each test
- **Error Handling**: Clear error messages for failed tests
- **Data Persistence**: Client ID persists between tests
- **Responsive Design**: Works on desktop and mobile
- **Visual Feedback**: Color-coded success/error indicators

## Command Line Testing

### Running Tests from Terminal

```bash
# Run all tests
php resources/php/test-runner.php

# Run specific test
php resources/php/test-runner.php auth
php resources/php/test-runner.php client
php resources/php/test-runner.php signature
php resources/php/test-runner.php action
php resources/php/test-runner.php workflow
php resources/php/test-runner.php ip
```

### Available Command Line Tests

| Test Name | Description |
|-----------|-------------|
| `auth` | Test authentication endpoint |
| `client` | Test client creation |
| `signature` | Test signature upload |
| `action` | Test action trigger |
| `workflow` | Test complete workflow |
| `ip` | Test IP detection |
| `all` | Run all tests (default) |

### Command Line Output

The command line runner provides:

- **Detailed Progress**: Step-by-step test execution
- **Result Summary**: Pass/fail counts and success rate
- **JSON Results**: Detailed results saved to `test-results.json`
- **Error Details**: Full error messages for debugging

### Example Command Line Output

```
🧪 Starting Mendelsons API Test Suite
=====================================

=== Testing Authentication ===
[✅ PASS] Authentication: Token received: eyJhbGciOiJIUzI1NiIs...

=== Testing IP Detection ===
[✅ PASS] IP Detection: IP detected: 192.168.1.100

=== Testing Client Creation ===
[✅ PASS] Client Creation: Client created with ID: 12345

=== Testing Signature Upload ===
[✅ PASS] Signature Upload: Signature uploaded successfully

=== Testing Action Trigger ===
[✅ PASS] Action Trigger: Action triggered successfully

=== Testing Complete Workflow ===
[✅ PASS] Complete Workflow: Application submitted successfully

=====================================
📊 Test Results Summary
=====================================
Total Tests: 6
Passed: 6
Failed: 0
Success Rate: 100.0%

🎉 All tests passed!
📄 Test results saved to: test-results.json
```

## AJAX Endpoints

The `test-endpoints.php` file provides RESTful endpoints for web-based testing:

### Endpoint Structure

```
POST resources/php/test-endpoints.php?action={action_name}
```

### Available Actions

| Action | Description | Required Data |
|--------|-------------|---------------|
| `auth` | Test authentication | None |
| `createClient` | Create test client | Client data object |
| `uploadSignature` | Upload signature | clientId, signatureData |
| `triggerAction` | Trigger action | clientId |
| `completeWorkflow` | Run complete workflow | clientData, signatureData |
| `getClientIP` | Get client IP | None |
| `testConnection` | Test basic connection | None |

### Response Format

All endpoints return JSON responses in this format:

```json
{
    "success": true,
    "message": "Operation completed successfully",
    "data": { /* response data */ },
    "clientId": "12345",
    "error": "Error message if failed",
    "timestamp": "2024-01-15 10:30:45"
}
```

## Test Data

### Client Data Structure

The test suite generates random client data with this structure:

```php
[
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
]
```

### Signature Data

Test signature is a 1x1 pixel PNG image encoded in base64:

```
data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==
```

## Error Handling

### Common Error Scenarios

1. **Authentication Failures**
   - Invalid credentials
   - Network connectivity issues
   - SSL certificate problems

2. **Client Creation Failures**
   - Missing required fields
   - Invalid data formats
   - Duplicate email addresses

3. **Signature Upload Failures**
   - Invalid base64 data
   - Missing client ID
   - File size limits

4. **Action Trigger Failures**
   - Invalid client ID
   - Network timeouts
   - API endpoint issues

### Error Response Format

```json
{
    "success": false,
    "message": "Operation failed",
    "error": "Detailed error message",
    "timestamp": "2024-01-15 10:30:45"
}
```

## Debugging

### Enable Debug Logging

The API class automatically logs all operations to PHP error log. Check your PHP error log for detailed debugging information:

```bash
# View PHP error log
tail -f /var/log/php_errors.log

# Or check your web server's error log
tail -f /var/log/apache2/error.log
```

### Common Debug Steps

1. **Check Network Connectivity**
   ```bash
   curl -I https://agentapi.mendelsons.co.uk
   ```

2. **Verify PHP Extensions**
   ```bash
   php -m | grep -E "(curl|json|openssl)"
   ```

3. **Test Authentication Manually**
   ```bash
   curl -X POST https://agentapi.mendelsons.co.uk/api/token \
        -H "Content-Type: application/json" \
        -d '{"username":"naass","password":"s7ImN'\''lY65$h"}'
   ```

## Best Practices

### Testing Workflow

1. **Start with Authentication**: Always test auth first
2. **Test Individual Components**: Test each API method separately
3. **Run Complete Workflow**: Test the full end-to-end process
4. **Verify Results**: Check that all expected data is returned
5. **Clean Up**: Remove test data if needed

### Production Considerations

- **Use Test Environment**: Always test in a non-production environment
- **Monitor API Limits**: Be aware of rate limiting
- **Handle Errors Gracefully**: Implement proper error handling
- **Log Everything**: Keep detailed logs for debugging
- **Secure Credentials**: Never hardcode credentials in production

## Troubleshooting

### Common Issues

| Issue | Cause | Solution |
|-------|-------|----------|
| "Class not found" | Missing include | Check file paths and includes |
| "cURL error" | Network/SSL issue | Check connectivity and certificates |
| "Authentication failed" | Wrong credentials | Verify username/password |
| "Client creation failed" | Invalid data | Check required fields and formats |
| "Signature upload failed" | Invalid base64 | Verify signature data format |

### Getting Help

1. Check the PHP error log for detailed error messages
2. Verify all required PHP extensions are installed
3. Test network connectivity to API endpoints
4. Review the API documentation for required fields
5. Contact Mendelsons support for API-specific issues

## Integration with CI/CD

The command-line test runner can be integrated into continuous integration pipelines:

```yaml
# Example GitHub Actions workflow
- name: Test Mendelsons API
  run: |
    php resources/php/test-runner.php all
    if [ $? -eq 0 ]; then
      echo "All tests passed"
    else
      echo "Some tests failed"
      exit 1
    fi
```

This ensures your API integration is tested automatically on every code change.
