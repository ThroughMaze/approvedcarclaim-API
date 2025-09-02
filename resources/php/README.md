# Mendelsons API - PHP Integration

This PHP class provides a complete integration with the Mendelsons API for client management, signature uploads, and workflow automation.

## Features

- **Authentication**: Secure token-based authentication
- **Client Creation**: Create new clients with comprehensive data
- **Signature Upload**: Upload base64-encoded signature images
- **Action Triggering**: Trigger post-client actions
- **Complete Workflow**: End-to-end client onboarding process
- **Error Handling**: Comprehensive error handling and logging
- **IP Detection**: Automatic client IP address detection

## Requirements

- PHP 7.4 or higher
- cURL extension enabled
- JSON extension enabled
- SSL/TLS support for HTTPS requests

## Installation

1. Copy the `mendelsons-api.php` file to your project directory
2. Include the file in your PHP script:

```php
require_once 'mendelsons-api.php';
```

## Quick Start

```php
<?php
require_once 'mendelsons-api.php';

// Initialize the API
$api = new MendelsonsAPI();

// Prepare client data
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

// Base64 encoded signature (from signature pad or file upload)
$signatureData = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==';

// Execute complete workflow
$result = $api->completeWorkflow($clientData, $signatureData);

if ($result['success']) {
    echo "Success: " . $result['message'];
    echo "Client ID: " . $result['clientId'];
} else {
    echo "Error: " . $result['message'];
    echo "Details: " . $result['error'];
}
?>
```

## API Methods

### Constructor

```php
$api = new MendelsonsAPI();
```

Creates a new instance of the MendelsonsAPI class with default configuration.

### Authentication

```php
$token = $api->authenticate();
```

Authenticates with the Mendelsons API and returns an access token. This method is called automatically by other methods if no token is present.

### Client Creation

```php
$client = $api->createClient($clientData);
```

Creates a new client with the provided data. The `MarketingSourceId` is automatically set to 88.

**Required Client Data Fields:**
- `firstName` - Client's first name
- `lastName` - Client's last name
- `email` - Client's email address
- `phone` - Client's phone number
- `address` - Address object with street, city, postcode, country
- `dateOfBirth` - Date of birth (YYYY-MM-DD format)
- `nationalInsuranceNumber` - UK National Insurance number

### Signature Upload

```php
$result = $api->uploadSignature($clientId, $clientContactId, $signatureData, $fileName);
```

Uploads a base64-encoded signature image for a client.

**Parameters:**
- `$clientId` - The client ID
- `$clientContactId` - The client contact ID (usually same as client ID)
- `$signatureData` - Base64 encoded image data
- `$fileName` - Optional filename (default: 'signature.png')

### Action Triggering

```php
$result = $api->triggerAction($clientId);
```

Triggers a post-client action (ActionTypeId: 1918) for the specified client.

### Complete Workflow

```php
$result = $api->completeWorkflow($clientData, $signatureData);
```

Executes the complete client onboarding workflow:
1. Creates a new client
2. Uploads the signature
3. Triggers the post-client action

**Returns:**
```php
[
    'success' => true/false,
    'clientId' => 'client_id_or_null',
    'message' => 'Success or error message',
    'error' => 'Error details (if failed)'
]
```

### Utility Methods

#### Get Client IP

```php
$ip = $api->getClientIP();
```

Returns the client's IP address, with fallback to server IP or localhost.

## Error Handling

The API uses PHP exceptions for error handling. Always wrap API calls in try-catch blocks:

```php
try {
    $result = $api->createClient($clientData);
    // Handle success
} catch (Exception $e) {
    // Handle error
    error_log('API Error: ' . $e->getMessage());
}
```

## Logging

The API automatically logs important events and errors using PHP's `error_log()` function. Check your PHP error log for debugging information.

## Configuration

The API uses the following default endpoints:
- **Base URL**: `https://agentapi.mendelsons.co.uk`
- **Legacy URL**: `https://webapix.mendelsons.co.uk`
- **Q-Legal URL**: `https://agentapi.q-legal.co.uk`

Credentials are set in the constructor. In production, consider moving these to environment variables or a configuration file.

## Security Considerations

1. **Credentials**: Store API credentials securely (environment variables, encrypted config files)
2. **HTTPS**: All API communications use HTTPS
3. **Input Validation**: Validate all client data before sending to the API
4. **Error Messages**: Don't expose sensitive error details to end users
5. **Logging**: Be careful not to log sensitive data (passwords, tokens, etc.)

## Examples

See `example-usage.php` for comprehensive examples including:
- Basic client creation
- Complete workflow execution
- Individual operation handling
- Error handling patterns
- IP address detection

## Troubleshooting

### Common Issues

1. **Authentication Failures**
   - Verify credentials are correct
   - Check network connectivity
   - Ensure SSL certificates are valid

2. **Client Creation Failures**
   - Validate all required fields are present
   - Check data format (dates, phone numbers, etc.)
   - Verify email format

3. **Signature Upload Issues**
   - Ensure signature data is properly base64 encoded
   - Check file size limits
   - Verify image format (PNG recommended)

4. **Network Issues**
   - Check firewall settings
   - Verify DNS resolution
   - Test with curl from command line

### Debug Mode

Enable detailed logging by checking PHP error logs after API calls. The API logs all requests, responses, and errors.

## Support

For API-specific issues, contact Mendelsons support. For integration questions, refer to the example files and this documentation.
