<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\ApiClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    /**
     * Show login page
     */
    public function showLogin()
    {
        // If already logged in, redirect to dashboard
        if (Session::has('api_token')) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Handle login form submission
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        try {
            $response = ApiClient::post('/login', [
                'email' => $request->email,
                'password' => $request->password,
            ]);

            // Store token and user data in session
            Session::put('api_token', $response['token'] ?? $response['access_token'] ?? null);
            Session::put('user', $response['user'] ?? $response['data'] ?? []);

            return redirect()
                ->intended(route('dashboard'))
                ->with('success', 'Login successful!');
        } catch (\Exception $e) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => $e->getMessage()]);
        }
    }

    /**
     * Show register page
     */
    public function showRegister()
    {
        // If already logged in, redirect to dashboard
        if (Session::has('api_token')) {
            return redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    /**
     * Handle register form submission
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        try {
            $response = ApiClient::post('/register', [
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password,
                'password_confirmation' => $request->password_confirmation,
            ]);

            // Auto-login after registration
            if (isset($response['token']) || isset($response['access_token'])) {
                Session::put('api_token', $response['token'] ?? $response['access_token']);
                Session::put('user', $response['user'] ?? $response['data'] ?? [
                    'name' => $request->name,
                    'email' => $request->email,
                ]);

                return redirect()
                    ->route('dashboard')
                    ->with('success', 'Registration successful! Welcome!');
            }

            // If no token, try to login automatically
            try {
                $loginResponse = ApiClient::post('/login', [
                    'email' => $request->email,
                    'password' => $request->password,
                ]);

                Session::put('api_token', $loginResponse['token'] ?? $loginResponse['access_token'] ?? null);
                Session::put('user', $loginResponse['user'] ?? $loginResponse['data'] ?? []);

                return redirect()
                    ->route('dashboard')
                    ->with('success', 'Registration successful! Welcome!');
            } catch (\Exception $loginError) {
                // If auto-login fails, redirect to login page
                return redirect()
                    ->route('login')
                    ->with('success', 'Registration successful! Please login.');
            }
        } catch (\Exception $e) {
            $errors = ['email' => $e->getMessage()];
            
            // Handle validation errors from backend
            if (str_contains($e->getMessage(), 'validation')) {
                $errors = ['email' => 'Registration failed. Please check your input.'];
            }

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors($errors);
        }
    }

    /**
     * Handle logout
     */
    public function logout()
    {
        $token = Session::get('api_token');

        // Call backend logout API if token exists
        if ($token) {
            try {
                ApiClient::post('/logout', [], $token);
            } catch (\Exception $e) {
                // Log error but continue with logout
                \Log::warning('Logout API call failed', ['error' => $e->getMessage()]);
            }
        }

        // Clear session
        Session::forget(['api_token', 'user']);

        return redirect()
            ->route('login')
            ->with('success', 'Logged out successfully!');
    }
}

