<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        return response()->json([
            'status' => 'succes',
            'message' => 'Utilisateur cree avec succes.',
            'data' => [
                'token' => $user->createToken('auth_token')->plainTextToken,
                'user' => $user
            ],
        ], 201);
    }
    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'indentifiants invalides',
            ], 401);
        }
        return response()->json([
            'status' => 'succes',
            'message' => 'Connexion reussie.',
            'data' => [
                'token' => $user->createToken('auth_token')->plainTextToken,
                'user' => $user,
            ],
        ]);
    }
    public function logout(Request $request)
    {
        
        if ($request->user()) {
            $request->user()->currentAccessToken()->delete();
            return response()->json([
                'status'=>'succes',
                'message' => 'Deconnecte avec succes',
            ]);
        }
    }
}
