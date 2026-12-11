<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Society;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $society = Society::with('regional')
            ->where('id_card_number', $request->id_card_number)
            ->first();
        if (!$society || !Hash::check((string) $request->password, $society->password)) {
            return response()->json(['message' => 'ID Card Number or Password incorrect', 401]);
        }

        $token = $society->createToken('society-token')->plainTextToken;

        return response()->json([
            'name' => $society->name,
            'born_date' =>$society->born_date,
            'gender' => $society->gender,
            'address' => $society->address,
            'token' => $token,
            'regional' => $society->regional,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout success']);
    }
}
