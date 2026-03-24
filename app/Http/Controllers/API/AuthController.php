<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    //

    public function register(Request $request)
    {
        try {

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:3'
            ]);

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password'])
            ]);

            return response()->json([
                'status' => true,
                'message' => 'User registered successfully',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email
                ]
            ], 201);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

   public function SinIn(Request $request){
    $validateUser = Validator::make($request->all(), [
        'email' => 'required|email',
        'password' => 'required|min:3'
    ]);

    if ($validateUser->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Validation error',
            'errors' => $validateUser->errors()
        ], 422);
    }

    if (Auth::attempt($request->only(['email', 'password']))) {

        $authUser = Auth::user();

        return response()->json([
            'status' => true,
            'message' => 'User logged in successfully',
            'token' => $authUser->createToken("API Token")->plainTextToken,
            'token_type' => 'Bearer'
        ], 200);

    } else {
        return response()->json([
            'status' => false,
            'message' => 'Invalid email or password',
        ], 401);
    }
}

        public function LogOut(Request $request){
            // $request->user()->currentAccessToken()->delete();
            $user = $request->user();
            $user->tokens()->delete();
            return response()->json([
                'status' => true,
                'user' => $request->user(),
                'message' => 'You have been logged out successfully',
            ], 200);
            
        }



}
