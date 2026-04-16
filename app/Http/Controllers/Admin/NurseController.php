<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class NurseController extends Controller
{
    public function dashboard()
    {
        $user = Session::get('user', []);
        return view('admin.nurse.dashboard', compact('user'));
    }
}
