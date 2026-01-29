<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    // GET /api/roles
    public function index()
    {
        $roles = Role::included()->filter()->sort()->get();

        return response()->json($roles);
    }

    // GET /api/roles/{id}
    public function show($id)
    {
        $roles = Role::included()->findOrFail($id);

        return response()->json($roles);
    }

    // POST /api/roles
    public function store(Request $request)
    {
        // validación de campos
        $request->validate([
            'name'  => 'required|string|max:255', 
        ]);

        // crea el registro usando solo los campos permitidos
        $roles = Role::create($request->only([
            'name'
        ]));

        return response()->json($roles, 201); // respuesta con código de creación
    }
}
