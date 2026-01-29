<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // GET /api/users
    public function index()
    {
        $users = User::included()->filter()->sort()->get();
        return response()->json($users);
    }

    // GET /api/users/{id}
    public function show($id)
    {
        $users = User::included()->findOrFail($id);
        return response()->json($users);
    }

    // POST /api/users
    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'password' => 'required|string|max:255',
        ]);

        $users = User::create($request->only([
            'name','email','password'
        ]));

        return response()->json($users, 201);
    }
}
