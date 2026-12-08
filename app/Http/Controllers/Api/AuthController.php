<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = [
            'name' => $request->input('usuario'),
            'password' => $request->input('clave'),
        ];

        if (!$token = Auth::guard('api')->attempt($credentials)) {
            return response()->json([
                'status' => 'error',
                'mensaje' => 'Credenciales inválidas'
            ], 401);
        }

        return response()->json([
            'status' => 'ok',
            'mensaje' => 'Autenticación exitosa',
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::guard('api')->factory()->getTTL() * 60
        ], 200);
    }

    public function logout()
    {
        Auth::guard('api')->logout();

        return response()->json([
            'status' => 'ok',
            'mensaje' => 'Sesión API cerrada y token invalidado'
        ], 200);
    }
}