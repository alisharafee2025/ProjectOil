<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController 
{
    public function index()
    {
        return User::with(['role','branch'])->get();
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['password'] = bcrypt($request->password);

        return User::create($data);
    }

    public function show(User $user)
    {
        return $user->load(['role','branch']);
    }

    public function update(Request $request, User $user)
    {
        if ($request->password) {
            $request['password'] = bcrypt($request->password);
        }

        $user->update($request->all());
        return $user;
    }

    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['message' => 'User deleted']);
    }
}