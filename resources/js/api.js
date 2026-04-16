/**
 * API Helper - Connects to separate backend API
 * Backend URL is configured via window.BACKEND_API_URL (set in Blade templates)
 */

const API_BASE = window.BACKEND_API_URL || "http://localhost:8000/api";

/**
 * Make API request with automatic token handling
 * @param {string} endpoint - API endpoint (e.g., '/login', '/appointments')
 * @param {Object} options - Fetch options (method, body, etc.)
 * @returns {Promise<Object>}
 */
async function apiRequest(endpoint, options = {}) {
    const token = localStorage.getItem("auth_token");

    const headers = {
        "Content-Type": "application/json",
        ...(token ? { Authorization: `Bearer ${token}` } : {}),
        ...(options.headers || {}),
    };

    const response = await fetch(API_BASE_URL + endpoint, {
        ...options,
        headers,
    });

    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
        throw data;
    }

    return data;
}

// Export for use in other modules
if (typeof window !== "undefined") {
    window.apiRequest = apiRequest;
}
