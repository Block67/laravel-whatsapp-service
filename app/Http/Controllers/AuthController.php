<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Str;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{

 public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:6',
            'plan' => 'required|in:basic,pro,entreprise'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $limits = Subscription::getPlanLimits($request->plan);
        
        Subscription::create([
            'user_id' => $user->id,
            'plan' => $request->plan,
            'max_sessions' => $limits['max_sessions'],
            'messages_per_day' => $limits['messages_per_day'],
            'is_active' => true,
            'expires_at' => now()->addDays(30),
        ]);

        return response()->json([
            'message' => 'Utilisateur créé avec succès',
            'user' => $user,
            'api_key' => $user->api_key,
            'subscription' => $user->subscription
        ], 201);
    }

    public function getApiKey(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['error' => 'Identifiants invalides'], 401);
        }

        return response()->json([
            'api_key' => $user->api_key,
            'subscription' => $user->subscription
        ]);
    }
}