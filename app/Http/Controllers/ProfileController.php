<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // GET /api/profiles
    public function index()
    {
        $profiles = Profile::included()->filter()->sort()->get();
        return response()->json($profiles);
    }

    // GET /api/profiles/{id}
    public function show($id)
    {
        $profiles = Profile::included()->findOrFail($id);
        return response()->json($profiles);
    }

    // POST /api/profiles
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'phone'   => 'required|string|max:255',
            'address' => 'required|string|max:255',
        ]);

        $profiles = Profile::create($request->only([
            'user_id','phone','address'
        ]));

        return response()->json($profiles, 201);
    }
}
