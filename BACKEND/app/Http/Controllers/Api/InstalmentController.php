<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Instalment;

class InstalmentController extends Controller
{
    public function index()
    {
        $cars = Instalment::width(['brand', 'availableMonths'])->get()
           ->map(fn ($item) => $this->format($item));
        return response()->json(['cars' => $cars]);
    }

    public function show($id)
    {
        $item = Instalment::width(['brand', 'availableMonths'])->find($id);

        if(!$item) {
            return response()->json(['message' => 'Instalment not found'], 404);
        }

        return response()->json(['instalment' =>$this->format($item)]);
    }

    private function format($item)
    {
        return [
            'id' => $item->id,
            'car' => $item->cars,
            'brand' => $item->brand->brand ?? null,
            'price' => (string) $item->price,
            'description' => $item->description,
            'available_month' => $item->availableMonths->map(fn ($m) => [
                'month' => $m->month,
                'description' => $m->description,
            ])->values(),
        ];
    }
}
