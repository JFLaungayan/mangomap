<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lot;
use Illuminate\Support\Facades\DB;

class LotController extends Controller
{
public function store(Request $request)
{
    $validated = $request->validate([
        'lot_tag' => 'required|string|max:255',
        'lot_name' => 'required|string|max:255',
        'description' => 'nullable|string|max:500',
        'status' => 'required|in:Active,Inactive',

        'coordinates' => 'required|array|min:3',
        'coordinates.*.lat' => 'required|numeric',
        'coordinates.*.lng' => 'required|numeric',

        'viewpoints' => 'nullable|array',
        'viewpoints.*.lat' => 'required|numeric',
        'viewpoints.*.lng' => 'required|numeric',
        'viewpoints.*.image' => 'required|image|max:10240',
    ]);

    $lot = Lot::create([
        'lot_tag' => $validated['lot_tag'],
        'lot_name' => $validated['lot_name'],
        'description' => $validated['description'] ?? null,
        'status' => $validated['status'],
        'coordinates' => $validated['coordinates'],
    ]);

    foreach ($validated['viewpoints'] ?? [] as $viewpoint) {

        $imagePath = $viewpoint['image']->store(
            'lot-viewpoints',
            'public'
        );

        $lot->viewpoints()->create([
            'coordinates' => [
                'lat' => $viewpoint['lat'],
                'lng' => $viewpoint['lng'],
            ],
            'image' => $imagePath,
        ]);

    }

    return response()->json([
        'message' => 'Lot created successfully.',
        'lot' => $lot->load('viewpoints'),
    ], 201);
}

public function update(Request $request, Lot $lot)
{
    $validated = $request->validate([
        'lot_tag' => 'required|string|max:30',
        'lot_name' => 'required|string|max:255',
        'description' => 'nullable|string|max:500',
        'status' => 'required|in:Active,Inactive',

        'coordinates' => 'required|array|min:3',
        'coordinates.*.lat' => 'required|numeric',
        'coordinates.*.lng' => 'required|numeric'
    ]);

    $lot->update($validated);

    return response()->json([
        'message' => 'Lot Updated Successfully',
        'lot' => '$lot'
    ]);
}

    public function mapLots()
    {
        $lots = Lot::with('viewpoints')
            ->select(
                'id',
                'lot_tag',
                'lot_name',
                'description',
                'status',
                'coordinates'
            )
            ->get();

        return response()->json($lots);
    }
}
