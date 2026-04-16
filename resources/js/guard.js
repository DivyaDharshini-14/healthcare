/**
 * Auth Guard - Protects pages that require authentication
 * Redirects to login if user is not authenticated
 */

(function() {
    const token = localStorage.getItem('auth_token');
    
    if (!token) {
        // Store the current URL to redirect back after login
        const currentPath = window.location.pathname;
        if (currentPath !== '/login' && currentPath !== '/register') {
            sessionStorage.setItem('redirect_after_login', currentPath);
        }
        
        window.location.href = '/login';
    }
})();


