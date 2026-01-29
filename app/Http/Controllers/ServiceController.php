<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    // GET /api/loans
    public function index()
    {
        $loans = Loan::included()->filter()->sort()->get();

        return response()->json($loans);
    }









    // ets ano tiene que tener nada ...............................................










    
    // GET /api/loans/{id}
    public function show($id)
    {
        $loans = Loan::included()->findOrFail($id);

        return response()->json($loans);
    }

    // POST /api/participants
    public function store(Request $request)
    {
        // validación de campos
        $request->validate([

            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',

            'loan_date'  => 'required|string|max:255', 
            'return_date'    => 'required|string|max:255',
            'status'    => 'required|string|max:255',

            
        ]);
        
        // crea el registro usando solo los campos permitidos
        $loans = Loan::create($request->only([
            'user_id','book_id','loan_date','return_date','status'
        ]));

        return response()->json($loans, 201); // respuesta con código de creación
    }
}
