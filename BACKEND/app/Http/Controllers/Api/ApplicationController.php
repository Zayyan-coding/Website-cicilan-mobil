<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AvailableMonth;
use App\Models\InstalmentApplySociety;
use App\Models\InstalmentApplyStatus;
use App\Models\Validation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ApplicationController extends Controller
{
    public function store(Request $request)
    {
        $society = $request->user();

        $check = Validator::make($request->all(), [
            'instalment_id' => 'required|integer|exists:instalment,id',
            'months' => 'required|integer',
            'notes' => 'nullable|string',
        ]);

        if ($check->fails()) {
            return response()->json([
                'message' => 'Invalid field',
                'errors' => $check->errors(),
            ], 401);
        }

        $validation = Validation::where('society_id', $society->id)->first();
        if (!$validation || $validation->status !== 'accepted') {
            return response()->json([
                'message' => 'Your data validator must be accepted by validator before',
            ], 401);
        }

        if (InstalmentApplySociety::where('society_id', $society->id)->exists()) {
            return response()->json([
                'message' => 'Application for a instalment can only be once',
            ], 401);
        }

        $month = AvailableMonth::where('instalment_id', $request->instalment_id)
           ->where('month', $request->months)
           ->first();
        if (!$month) {
            return response()->json([
                'message' => 'Invalid field',
                'errors' => ['months' => ['The selected months is invalid.']],
            ], 401);
        }

        DB::transaction(function () use ($request, $society, $month) {
            $apply = InstalmentApplySociety::create([
                'notes' => $request->notes,
                'available_month' => $month->month,
                'date' => now()->toDateString(),
                'society_id' => $society->id,
                'instalment_id' =>$request->instalment_id,
            ]);

            InstalmentApplyStatus::create([
                'date' => now()->toDateString(),
                'society_id' => $society->id,
                'instalment_id' => $request->instalment_id,
                'available_month_id' => $month->id,
                'instalment_apply_societies_id' => $apply->id,
                'status' => 'pending',
            ]);
        });

        return response()->json(['message' => 'Applying for Instalment successful']);
    }

    public function index(Request $request)
    {
        $applies = InstalmentApplySociety::with(['instalment.brand', 'status'])
           ->where('society_id', $request->user()->id)
           ->get()
           ->groupBy('instalment_id');

        $instalments = [];
        foreach ($applies as $rows) {
            $car = $rows->first()->instalment;

            $instalments[] = [
                'id' => $car->id,
                'car' => $car->cars,
                'brand' => $car->brand->brand ?? null,
                'price' => (string) $car->price,
                'description' => $car->description,
                'applications' => $rows->map(fn ($row) => [
                    'month' => (string) $row->available_month,
                    'nominal' => (string) floor($car->price / $row->available_month),
                    'apply_status' => $row->status->status ?? 'pending',
                    'notes' => $row->notes,
                    'date' => $row->date,
                ])->values(),
            ];
        }

        return response()->json(['instalments' => $instalments]);
    }
}
