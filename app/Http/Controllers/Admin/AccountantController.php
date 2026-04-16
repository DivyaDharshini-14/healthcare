<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class AccountantController extends Controller
{
    public function dashboard()
    {
        $user = Session::get('user', []);
        return view('admin.accountant.dashboard', compact('user'));
    }
}
