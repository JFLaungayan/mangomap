<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Lot;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::with([
            'lot',
            'creator',
        ])
            ->orderBy('scheduled_at')
            ->get();

        return view(
            'activities.index',
            compact('activities')
        );
    }

public function show(Activity $activity)
{
    $activity->load([
        'lot',
        'creator',
    ]);

    return view(
        'activities.show',
        compact('activity')
    );
}
public function create(Request $request)
{
    $lots = Lot::select(
        'id',
        'lot_tag',
        'lot_name'
    )
        ->orderBy('lot_tag')
        ->get();

    $selectedLot = null;

    if ($request->filled('lot')) {

        $selectedLot =
            Lot::select(
                'id',
                'lot_tag',
                'lot_name'
            )
                ->find(
                    $request->lot
                );

    }

    return view(
        'activities.create',
        compact(
            'lots',
            'selectedLot'
        )
    );
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lot_id' => [
                'required',
                'exists:lots,id',
            ],

            'activity_type' => [
                'required',
                'string',
                'max:50',
            ],

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'scheduled_at' => [
                'required',
                'date',
            ],
        ]);

        Activity::create([
            ...$validated,

            'status' =>
                'Scheduled',

            'remarks' =>
                null,

            'created_by' =>
                auth()->id(),
        ]);

        return redirect()
            ->route('activities.index')
            ->with(
                'success',
                'Activity scheduled successfully.'
            );
    }
}