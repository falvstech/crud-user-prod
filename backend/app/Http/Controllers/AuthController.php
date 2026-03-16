<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'senha' => 'required',
        ]);

        if (!Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['senha']])) {
            return response()->json(['message' => 'Credenciais invalidas.'], 401);
        }

        $user = Auth::user();

        if (!$user->is_admin) {
            Auth::logout();
            return response()->json(['message' => 'Acesso restrito a administradores.'], 403);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json(['token' => $token]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout realizado com sucesso.']);
    }
}
