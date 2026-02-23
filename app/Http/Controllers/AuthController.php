<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use PDO;

class AuthController extends Controller
{
    public function register(Request $request){

        $validated = $request->validate([
            'name' => 'required|string|max:32',
            'email' => [
                'required',
                'email:rfc,dns',
                'unique:users',
                'max:255',
            ],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)->max(64),
            ],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user, 
            'token' => $token
        ], 201);

    }


    public function login(Request $request){

        $validated = $request->validate([
            'email' => [
                'required',
                'email:rfc,dns',
                'max:255',
            ],
            'password' => [
                'required',
                'string',
                Password::min(8)->max(64),
            ],
        ]);

        if (Auth::attempt($validated)){
            $user = Auth::user();
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'user' => $user,
                'token' => $token,
            ], 200);
        } else{
            return response()->json([
                'message' => 'Unauthorized',
            ], 401);
        }

    }


    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();  // метод delete() на самом деле отрабатывает, это лаг IDE

        return response()->json([
            'message' => 'Successfully logged out',
        ], 200);
    }
}
