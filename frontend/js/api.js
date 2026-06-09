/**
 * API Service for RecordWise
 * Handles all AJAX requests with centralized CSRF and error handling.
 */

const ApiService = {
    /**
     * Gets the CSRF token from cookies.
     */
    getCsrfToken() {
        const match = document.cookie.split('; ').find(row => row.startsWith('XSRF-TOKEN='));
        return match ? decodeURIComponent(match.split('=')[1]) : '';
    },

    /**
     * Initializes the CSRF cookie by making a GET request to Sanctum's endpoint.
     */
    async initCsrf() {
        if (!this.getCsrfToken()) {
            await fetch(`${CONFIG.API_URL}/sanctum/csrf-cookie`, {
                method: 'GET',
                credentials: 'include',
                headers: { 'Accept': 'application/json' }
            });
        }
    },

    /**
     * Handles global error states (401, 403, 419, etc).
     */
    handleError(response, data) {
        let errorMsg = data.message || 'An unexpected error occurred.';
        
        if (response.status === 401 || response.status === 419) {
            // Session expired or unauthorized
            errorMsg = 'Your session has expired or you are unauthorized. Please log in again.';
            setTimeout(() => {
                window.location.href = '/frontend/login.html';
            }, 2000);
        } else if (response.status === 403) {
            errorMsg = 'You do not have permission to perform this action.';
        } else if (response.status === 404) {
            errorMsg = 'The requested resource was not found.';
        } else if (response.status === 422 && data.errors) {
            // Get the first validation error
            errorMsg = Object.values(data.errors)[0][0];
        } else if (response.status >= 500) {
            errorMsg = 'Internal Server Error. Please try again later.';
        }

        console.error(`[API Error ${response.status}]:`, errorMsg);
        
        // Dispatch a custom event so the UI can show Bootstrap alerts
        window.dispatchEvent(new CustomEvent('api:error', { detail: { status: response.status, message: errorMsg } }));
        
        return { ok: false, status: response.status, message: errorMsg, data: data };
    },

    /**
     * Core request method
     */
    async request(endpoint, method = 'GET', body = null) {
        await this.initCsrf();

        const headers = {
            'Accept': 'application/json',
            'X-XSRF-TOKEN': this.getCsrfToken()
        };

        const options = {
            method,
            headers,
            credentials: 'include'
        };

        if (body) {
            if (body instanceof FormData) {
                // Let browser set multipart boundary
                options.body = body;
            } else {
                headers['Content-Type'] = 'application/json';
                options.body = JSON.stringify(body);
            }
        }

        try {
            // If the endpoint doesn't start with a slash, add it
            const path = endpoint.startsWith('/') ? endpoint : `/${endpoint}`;
            const url = `${CONFIG.API_URL}${path}`;

            const response = await fetch(url, options);
            const data = await response.json().catch(() => ({}));

            if (!response.ok) {
                return this.handleError(response, data);
            }

            return { ok: true, status: response.status, data: data };
        } catch (error) {
            console.error('[API Request Failed]:', error);
            const errorMsg = 'A network error occurred. Please check your connection.';
            window.dispatchEvent(new CustomEvent('api:error', { detail: { status: 0, message: errorMsg } }));
            return { ok: false, status: 0, message: errorMsg };
        }
    },

    async get(endpoint) {
        return this.request(endpoint, 'GET');
    },

    async post(endpoint, data) {
        return this.request(endpoint, 'POST', data);
    },

    async put(endpoint, data) {
        return this.request(endpoint, 'PUT', data);
    },

    async delete(endpoint) {
        return this.request(endpoint, 'DELETE');
    }
};

// Expose to window for global usage
window.ApiService = ApiService;
