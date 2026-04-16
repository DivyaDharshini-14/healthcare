<?php

namespace App\Http\Controllers;

use App\Services\ApiClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    /* =======================
       LOGIN & REGISTER PAGES
       ======================= */

    public function showLogin()
    {
        if (Session::has('api_token')) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function showRegister()
    {
        if (Session::has('api_token')) {
            return redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    /* =======================
       LOGIN & REGISTER ACTIONS
       ======================= */

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        try {
            $response = ApiClient::post('/login', [
                'email' => $request->email,
                'password' => $request->password,
            ]);

            // ✅ Save session
            Session::put('api_token', $response['token']);
            Session::put('user', $response['user']);

            // ✅ REDIRECT HERE
            return redirect()->route('dashboard');

        } catch (\Exception $e) {
            return back()->withErrors(['email' => $e->getMessage()]);
        }
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        try {
            $response = ApiClient::post('/register', [
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password,
                'password_confirmation' => $request->password_confirmation,
            ]);

            // ✅ Save session
            Session::put('api_token', $response['token']);
            Session::put('user', $response['user']);

            // ✅ REDIRECT HERE
            return redirect()->route('dashboard');

        } catch (\Exception $e) {
            return back()->withErrors(['email' => $e->getMessage()]);
        }
    }

    public function logout()
    {
        Session::flush();
        return redirect()->route('login');
    }

    /* =======================
       DASHBOARD & APPOINTMENTS
       ======================= */

    public function showDashboard()
    {
        $token = Session::get('api_token');
        $user = Session::get('user', []);
        $role = data_get($user, 'role') ?? (data_get($user, 'roles') ? data_get($user, 'roles.0') : null);

        if ($role === 'doctor') {
            return redirect()->route('doctor.dashboard');
        }

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($role === 'nurse') {
            return redirect()->route('nurse.dashboard');
        }

        if ($role === 'lab') {
            return redirect()->route('lab.dashboard');
        }

        if ($role === 'pharmacy') {
            return redirect()->route('pharmacy.dashboard');
        }

        if ($role === 'receptionist') {
            return redirect()->route('receptionist.dashboard');
        }

        if ($role === 'accountant') {
            return redirect()->route('accountant.dashboard');
        }

        $appointments = [];

        try {
            $response = ApiClient::get('/appointments', $token);
            $appointments = $response['data'] ?? $response ?? [];
        } catch (\Exception $e) {
            \Log::warning('Failed to fetch appointments', ['error' => $e->getMessage()]);
        }

        return view('auth.dashboard', compact('user', 'appointments'));
    }

    public function showAppointment()
    {
        return view('appointments.book');
    }

    public function storeAppointment(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'time' => 'required|string',
            'reason' => 'required|string|max:1000',
        ]);

        try {
            ApiClient::post('/appointments', $request->only('date','time','reason'), Session::get('api_token'));

            return redirect()->route('appointments.book')
                ->with('success', 'Appointment booked successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['reason' => $e->getMessage()]);
        }
    }
}
