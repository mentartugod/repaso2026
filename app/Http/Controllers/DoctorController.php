<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    // GET /api/doctors
    public function index()
    {
        $doctors = Doctor::included()->filter()->sort()->get();
        return response()->json($doctors);
    }

    // GET /api/doctors/{id}
    public function show($id)
    {
        $doctors = Doctor::included()->findOrFail($id);
        return response()->json($doctors);
    }

    // POST /api/doctors
    public function store(Request $request)
    {
        $request->validate([
            'specialty'   => 'required|string|max:255',
            'name'   => 'required|string|max:255',
        ]);




        $doctors = Doctor::create($request->only([
            'name','specialty'
        ]));

        return response()->json($doctors, 201);
    }
}
