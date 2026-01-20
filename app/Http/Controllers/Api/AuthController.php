<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request) 
{
    // 1. Validamos que los datos sean correctos
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|unique:users',
        'password' => 'required|string|min:8|confirmed', // requiere campo password_confirmation
    ]);

    // 2. Creamos el usuario en la DB
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    // 3. Generamos su primer token de inmediato
    $token = $user->createToken('auth_token')->plainTextToken;

    // 4. Respondemos con éxito
    return response()->json([
        'data' => $user,
        'access_token' => $token,
        'token_type' => 'Bearer',
    ], 201); // 201 significa "Recurso Creado"
}
}
