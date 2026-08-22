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

    public function create()
    {
        
    }
}