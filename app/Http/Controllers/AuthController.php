<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // Necesario para usar el modelo User
use Illuminate\Support\Facades\Hash; // Necesario para verificar la contraseña

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // Validación de datos
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Buscar usuario por email
        $user = User::where('email', $request->email)->first();

        // Verificar si existe y si la contraseña es correcta
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Credenciales inválidas'], 401);
        }

        // Crear token usando Laravel Sanctum
        $token = $user->createToken('api_token')->plainTextToken;

        // Respuesta con token y datos del usuario
        return response()->json([
            'token' => $token,
            'user' => $user
        ]);
    }
}
