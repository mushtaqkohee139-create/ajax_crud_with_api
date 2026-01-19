<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // REGISTER
    public function signUp(Request $res)
    {
        $validateuser = Validator::make($res->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        if ($validateuser->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validateuser->errors()
            ], 422);
        }

        $user = User::create([
            'name' => $res->name,
            'email' => $res->email,
            'password' => Hash::make($res->password),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Registration successful',
            'user' => $user
        ], 201);
    }

    // LOGIN
    public function login(Request $res)
    {
        $validateuser = Validator::make($res->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($validateuser->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validateuser->errors()
            ], 422);
        }

        if (Auth::attempt($res->only('email', 'password'))) {
            $user = Auth::user();

            return response()->json([
                'status' => true,
                'message' => 'Login successful',
                'token' => $user->createToken('API TOKEN')->plainTextToken,
                'token_type' => 'Bearer'
            ], 200);
        }

        return response()->json([
            'status' => false,
            'message' => 'Invalid credentials'
        ], 401);
    }

    // LOGOUT
    public function logout(Request $res)
    {
        $res->user()->tokens()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Logout successful'
        ], 200);
    }
}
