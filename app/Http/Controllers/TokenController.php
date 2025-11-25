<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TokenController extends Controller
{
    public function validateToken(Request $request)
    {
        // Retorna true y los datos del usuario autenticado
        return response()->json([
            'valid' => true,
            'user' => $request->user()
        ]);
    }
}
