<?php

namespace App\Http\Controllers;

use App\Models\Lot;
use App\Models\User;

class MapController extends Controller
{
    public function index()
    {
        $lots = Lot::all();
        $staff = User::query()
            ->where('role', 'Staff')
            ->where('status', 'Active')
            ->orderBy('username')
            ->get(['id', 'username']);

        return view('map.index', compact('lots', 'staff'));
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
