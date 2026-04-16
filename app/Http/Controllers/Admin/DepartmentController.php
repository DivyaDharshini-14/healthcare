<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ApiClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class DepartmentController extends Controller
{
    public function index()
    {
        return view('admin.departments.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'status' => 'required|in:active,inactive',
        ]);

        $token = Session::get('api_token');

        try {
            $response = ApiClient::post('/admin/departments', $data, $token);
            return response()->json($response, 201);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], max($e->getCode(), 400));
        }
    }

    public function update(string $id, Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'status' => 'required|in:active,inactive',
        ]);

        $token = Session::get('api_token');

        try {
            $response = ApiClient::put("/admin/departments/{$id}", $data, $token);
            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], max($e->getCode(), 400));
        }
    }

    public function destroy(string $id)
    {
        $token = Session::get('api_token');

        try {
            $response = ApiClient::delete("/admin/departments/{$id}", $token);
            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], max($e->getCode(), 400));
        }
    }
}
