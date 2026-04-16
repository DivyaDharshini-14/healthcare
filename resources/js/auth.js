/**
 * Authentication Handlers
 * Handles login and register form submissions
 */

// Login Form Handler
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    
    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const errorElement = document.getElementById('loginError');
            const submitButton = loginForm.querySelector('button[type="submit"]');
            const originalButtonText = submitButton.textContent;

            // Disable button and show loading
            submitButton.disabled = true;
            submitButton.textContent = 'Logging in...';

            // Clear previous errors
            if (errorElement) {
                errorElement.textContent = '';
            }

            try {
                const response = await apiRequest('/login', {
                    method: 'POST',
                    body: JSON.stringify({ email, password }),
                });

                // Store token
                localStorage.setItem('auth_token', response.token);

                // Redirect to dashboard or home
                window.location.href = response.redirect || '/dashboard';
            } catch (err) {
                if (errorElement) {
                    errorElement.textContent = err.message || 'Invalid credentials';
                } else {
                    alert(err.message || 'Login failed. Please try again.');
                }
            } finally {
                submitButton.disabled = false;
                submitButton.textContent = originalButtonText;
            }
        });
    }

    // Register Form Handler
    const registerForm = document.getElementById('registerForm');
    
    if (registerForm) {
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const passwordConfirm = document.getElementById('password_confirmation');
            const errorElement = document.getElementById('registerError');
            const submitButton = registerForm.querySelector('button[type="submit"]');
            const originalButtonText = submitButton.textContent;

            // Validate password confirmation if field exists
            if (passwordConfirm && password !== passwordConfirm.value) {
                if (errorElement) {
                    errorElement.textContent = 'Passwords do not match';
                }
                submitButton.disabled = false;
                submitButton.textContent = originalButtonText;
                return;
            }

            // Disable button and show loading
            submitButton.disabled = true;
            submitButton.textContent = 'Registering...';

            // Clear previous errors
            if (errorElement) {
                errorElement.textContent = '';
            }

            try {
                const payload = {
                    name,
                    email,
                    password,
                    ...(passwordConfirm && { password_confirmation: passwordConfirm.value }),
                };

                await apiRequest('/register', {
                    method: 'POST',
                    body: JSON.stringify(payload),
                });

                // Redirect to login page
                window.location.href = '/login';
            } catch (err) {
                if (errorElement) {
                    const errorMsg = err.errors 
                        ? Object.values(err.errors).flat().join(', ')
                        : err.message || 'Registration failed';
                    errorElement.textContent = errorMsg;
                } else {
                    alert(err.message || 'Registration failed. Please try again.');
                }
            } finally {
                submitButton.disabled = false;
                submitButton.textContent = originalButtonText;
            }
        });
    }
});

/**
 * Logout function
 */
async function logout() {
    try {
        await apiRequest('/logout', { method: 'POST' });
    } catch (err) {
        console.error('Logout error:', err);
    } finally {
        localStorage.removeItem('auth_token');
        window.location.href = '/login';
    }
}

// Export logout function
if (typeof window !== 'undefined') {
    window.logout = logout;
}


