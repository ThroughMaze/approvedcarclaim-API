// Mendelsons API Integration
class MendelsonsAPI {
    constructor() {
        this.baseURL = 'https://agentapi.mendelsons.co.uk';
        this.legacyURL = 'https://webapix.mendelsons.co.uk';
        this.qLegalURL = 'https://agentapi.q-legal.co.uk';
        this.token = null;
        this.username = 'naass';
        this.password = "s7ImN'lY65$h";
    }

    // Get authentication token
    async authenticate() {
        try {
            const response = await fetch(`${this.baseURL}/api/token`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    username: this.username,
                    password: this.password
                })
            });

            if (!response.ok) {
                throw new Error(`Authentication failed: ${response.status}`);
            }

            const data = await response.json();
            this.token = data.token || data.access_token;
            
            console.log('Authentication successful');
            return this.token;
        } catch (error) {
            console.error('Authentication error:', error);
            throw error;
        }
    }

    // Create new client
    async createClient(clientData) {
        if (!this.token) {
            await this.authenticate();
        }

        try {
            const payload = {
                ...clientData,
                MarketingSourceId: 88
            };

            const response = await fetch(`${this.baseURL}/ext/clients`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${this.token}`
                },
                body: JSON.stringify(payload)
            });

            if (!response.ok) {
                throw new Error(`Client creation failed: ${response.status}`);
            }

            const data = await response.json();
            console.log('Client created successfully:', data);
            return data;
        } catch (error) {
            console.error('Client creation error:', error);
            throw error;
        }
    }

    // Upload signature image
    async uploadSignature(clientId, clientContactId, signatureData, fileName = 'signature.png') {
        if (!this.token) {
            await this.authenticate();
        }

        try {
            const payload = {
                clientId: clientId,
                clientContactId: clientContactId,
                ipAddress: await this.getClientIP(),
                fileName: fileName,
                contentType: 'image/png',
                base64EncodedData: signatureData
            };

            const response = await fetch(`${this.baseURL}/ext/clients/contact/signature-image/base-64`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${this.token}`
                },
                body: JSON.stringify(payload)
            });

            if (!response.ok) {
                throw new Error(`Signature upload failed: ${response.status}`);
            }

            const data = await response.json();
            console.log('Signature uploaded successfully:', data);
            return data;
        } catch (error) {
            console.error('Signature upload error:', error);
            throw error;
        }
    }

    // Trigger post-client action
    async triggerAction(clientId) {
        try {
            const payload = {
                ClientId: clientId,
                ActionTypeId: 1918,
                AssignedToUserId: -1,
                ScheduledTime: new Date().toISOString()
            };

            const response = await fetch(`${this.qLegalURL}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    path: '/Actions/ScheduleAndRun',
                    method: 'POST',
                    body: payload
                })
            });

            if (!response.ok) {
                throw new Error(`Action trigger failed: ${response.status}`);
            }

            const data = await response.json();
            console.log('Action triggered successfully:', data);
            return data;
        } catch (error) {
            console.error('Action trigger error:', error);
            throw error;
        }
    }

    // Get client IP address (simplified)
    async getClientIP() {
        try {
            const response = await fetch('https://api.ipify.org?format=json');
            const data = await response.json();
            return data.ip;
        } catch (error) {
            console.warn('Could not get IP address, using fallback');
            return '127.0.0.1';
        }
    }

    // Complete workflow: create client, upload signature, trigger action
    async completeWorkflow(clientData, signatureData) {
        try {
            console.log('Starting Mendelsons API workflow...');
            
            // Step 1: Create client
            const client = await this.createClient(clientData);
            const clientId = client.id || client.clientId;
            
            if (!clientId) {
                throw new Error('No client ID returned from client creation');
            }
            
            // Step 2: Upload signature
            await this.uploadSignature(clientId, clientId, signatureData);
            
            // Step 3: Trigger action
            await this.triggerAction(clientId);
            
            console.log('Mendelsons API workflow completed successfully');
            return {
                success: true,
                clientId: clientId,
                message: 'Application submitted successfully'
            };
        } catch (error) {
            console.error('Workflow failed:', error);
            return {
                success: false,
                error: error.message,
                message: 'Application submission failed'
            };
        }
    }
}

// Global instance
window.mendelsonsAPI = new MendelsonsAPI();
