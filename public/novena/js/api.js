// public/novena/js/api.js

const API_BASE_URL = window.BACKEND_API_URL || "http://127.0.0.1:8000/api";

async function apiRequest(endpoint, options = {}) {
    try {
        const token = window.AUTH_TOKEN || null;
        const response = await fetch(`${API_BASE_URL}${endpoint}`, {
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
                ...(token ? { Authorization: `Bearer ${token}` } : {}),
                ...(options.headers || {}),
            },
            credentials: "include", // important for sanctum later
            ...options,
        });

        const data = await response.json();

        if (!response.ok) {
            throw data;
        }

        return data;
    } catch (error) {
        throw error;
    }
}
