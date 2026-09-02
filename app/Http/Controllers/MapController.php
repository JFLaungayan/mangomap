<?php

namespace App\Http\Controllers;

use App\Models\Lot;

class MapController extends Controller
{
    public function index()
    {
        $lots = Lot::all();

        return view('map.index', compact('lots'));
    }

    public function destroy(Lot $lot)
    {
        if (auth()->user()->role !== 'Admin') {
            return response()->json([
                'message' => 'You are not authorized to delete lots.'
            ], 403);
        }

        $lot->delete();

        return response()->json([
            'message' => 'Lot deleted successfully.'
        ]);
    }
}