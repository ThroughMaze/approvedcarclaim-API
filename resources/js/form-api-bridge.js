/**
 * Form API Bridge - Connects Application Form to Mendelsons PHP API
 * 
 * This script replaces the JavaScript API calls with PHP endpoint calls
 * for better security and server-side processing.
 */

class FormAPIBridge {
    constructor() {
        this.baseURL = 'resources/php/test-endpoints.php';
        this.isProcessing = false;
    }

    /**
     * Make API request to PHP endpoint
     * @param {string} action - API action (createClient, uploadSignature, etc.)
     * @param {Object} data - Request data
     * @returns {Promise<Object>} API response
     */
    async makeRequest(action, data = null) {
        const formData = new FormData();
        if (data) {
            formData.append('data', JSON.stringify(data));
        }

        try {
            const response = await fetch(`${this.baseURL}?action=${action}`, {
                method: 'POST',
                body: formData
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }

            const result = await response.json();
            
            if (!result.success) {
                throw new Error(result.error || result.message || 'API request failed');
            }

            return result;
        } catch (error) {
            console.error(`API request failed for action: ${action}`, error);
            throw error;
        }
    }

    /**
     * Transform form data to API-compatible structure
     * @param {FormData} formData - Raw form data
     * @returns {Object} Transformed client data
     */
    transformFormData(formData) {
        return {
            firstName: formData.get('first_name'),
            lastName: formData.get('surname'),
            title: formData.get('title'),
            email: formData.get('email'),
            mobile: formData.get('mobile'),
            dateOfBirth: formData.get('dob'),
            address1: formData.get('address1'),
            address2: formData.get('address2'),
            town: formData.get('town'),
            county: formData.get('county'),
            postcode: formData.get('postcode'),
            previousLastName: formData.get('previous_last_name') || '',
            madeClaim: formData.get('made_claim'),
            confirmVehicle: formData.get('confirm_vehicle') === 'on',
            MarketingSourceId: 88 // Default marketing source
        };
    }

    /**
     * Test authentication with the API
     * @returns {Promise<Object>} Authentication result
     */
    async testAuthentication() {
        return await this.makeRequest('auth');
    }

    /**
     * Create a new client
     * @param {Object} clientData - Client information
     * @returns {Promise<Object>} Client creation result
     */
    async createClient(clientData) {
        return await this.makeRequest('createClient', clientData);
    }

    /**
     * Upload signature for a client
     * @param {string} clientId - Client ID
     * @param {string} signatureData - Base64 signature data
     * @returns {Promise<Object>} Upload result
     */
    async uploadSignature(clientId, signatureData) {
        const data = {
            clientId: clientId,
            clientContactId: clientId,
            signatureData: signatureData,
            fileName: 'client_signature.png'
        };
        
        return await this.makeRequest('uploadSignature', data);
    }

    /**
     * Trigger post-client action
     * @param {string} clientId - Client ID
     * @returns {Promise<Object>} Action result
     */
    async triggerAction(clientId) {
        return await this.makeRequest('triggerAction', { clientId: clientId });
    }

    /**
     * Complete the entire workflow (replaces window.mendelsonsAPI.completeWorkflow)
     * @param {Object} clientData - Client information
     * @param {string} signatureData - Base64 signature data
     * @returns {Promise<Object>} Workflow completion result
     */
    async completeWorkflow(clientData, signatureData) {
        if (this.isProcessing) {
            throw new Error('Another request is already being processed');
        }

        this.isProcessing = true;

        try {
            const data = {
                clientData: clientData,
                signatureData: signatureData
            };

            const result = await this.makeRequest('completeWorkflow', data);
            return result;
        } finally {
            this.isProcessing = false;
        }
    }

    /**
     * Test basic connectivity
     * @returns {Promise<Object>} Connection test result
     */
    async testConnection() {
        return await this.makeRequest('testConnection');
    }

    /**
     * Get client IP address
     * @returns {Promise<Object>} IP address result
     */
    async getClientIP() {
        return await this.makeRequest('getClientIP');
    }
}

// Create global instance to replace window.mendelsonsAPI
window.mendelsonsAPI = new FormAPIBridge();

// Export for module use if needed
if (typeof module !== 'undefined' && module.exports) {
    module.exports = FormAPIBridge;
}
