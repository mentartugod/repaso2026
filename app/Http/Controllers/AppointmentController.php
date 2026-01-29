<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    // GET /api/appointments
    public function index()
    {
        $appointments = Appointment::included()->filter()->sort()->get();
        return response()->json($appointments);
    }

    // GET /api/appointments/{id}
    public function show($id)
    {
        $appointments = Appointment::included()->findOrFail($id);
        return response()->json($appointments);
    }

    // POST /api/appointments
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date'   => 'required|string|max:255',
            'status' => 'required|string|max:255',
        ]);

        $appointments = Appointment::create($request->only([
            'user_id','doctor_id','appointment_date','status'
        ]));

        return response()->json($appointments, 201);
    }
}
