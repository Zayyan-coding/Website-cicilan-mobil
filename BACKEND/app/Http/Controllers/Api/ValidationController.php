<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Validation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ValidationController extends Controller
{
    public function store(Request $request)
    {
        $society = $request->user();

        $check = Validator::make($request->all(), [
            'job' => 'nullable|string|max:255',
            'job_description' => 'nullable|string',
            'income' => 'nullable|numeric|min:0',
            'reason_accepted' => 'required|string',
        ]);

        if ($check->fails()) {
            return response()->json([
                'message' => 'Invalid field',
                'errors' => $check->errors(),
            ], 422);
        }
        if (Validation::where('society_id', $society->id)->exists()) {
            return response()->json(['message' => 'Data validation has already been requested'], 401);
        }

        Validation::create([
            'society_id' => $society->id,
            'status' => 'pending',
            'job' => $request->job,
            'job_description' => $request->job_description,
            'income' => $request->income,
            'reason_accepted' => $request->reason_accepted,
        ]);

        return response()->json(['message' => 'Request data validation sent successful']);
    }

    public function show(Request $request)
    {
        $validation = Validation::with('validator')
           ->where('society_id', $request->user()->id)
           ->first();

        return response()->json(['validation' => $validation]);
    }
}
