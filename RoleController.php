<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController 
{
    public function index()
    {
        return Role::withCount('users')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name',
            'description' => 'nullable|string',
            'permissions' => 'nullable|array',
            'is_active' => 'boolean'
        ]);

        $role = Role::create([
            'name' => $request->name,
            'description' => $request->description,
            'permissions' => $request->permissions,
            'is_active' => $request->is_active ?? true,
        ]);

        return response()->json($role, 201);
    }

    public function show(Role $role)
    {
        return $role->load('users');
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name,' . $role->id,
            'description' => 'nullable|string',
            'permissions' => 'nullable|array',
            'is_active' => 'boolean'
        ]);

        $role->update($request->all());

        return response()->json($role);
    }

    public function destroy(Role $role)
    {
        if ($role->users()->count() > 0) {
            return response()->json([
                'message' => 'لا يمكن حذف دور مرتبط بمستخدمين'
            ], 400);
        }

        $role->delete();

        return response()->json(['message' => 'تم حذف الدور بنجاح']);
    }
}