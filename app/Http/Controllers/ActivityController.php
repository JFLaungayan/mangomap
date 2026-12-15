<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Lot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActivityController extends Controller
{
public function index(Request $request)
{
    $status =
        $request->query(
            'status',
            'Scheduled'
        );
    $dateFilter =
    $request->query(
        'date_filter'
    );

    $allowedStatuses = [
        'Scheduled',
        'Completed',
        'Cancelled',
    ];

    if (
        !in_array(
            $status,
            $allowedStatuses,
            true
        )
    ) {
        $status = 'Scheduled';
    }


    $search =
        trim(
            $request->query(
                'search',
                ''
            )
        );

    $lotId =
        $request->query(
            'lot'
        );

    $activityType =
        $request->query(
            'activity_type'
        );

    $date =
        $request->query(
            'date'
        );


    $activities =
        Activity::with([
            'lot',
            'creator',
        ])
            ->where(
                'status',
                $status
            )

            // Search
            ->when(
                $search !== '',
                function ($query) use ($search) {

                    $query->where(
                        function ($query) use ($search) {

                            $query
                                ->where(
                                    'title',
                                    'like',
                                    "%{$search}%"
                                )
                                ->orWhere(
                                    'activity_type',
                                    'like',
                                    "%{$search}%"
                                )
                                ->orWhereHas(
                                    'lot',
                                    function ($query) use ($search) {

                                        $query
                                            ->where(
                                                'lot_tag',
                                                'like',
                                                "%{$search}%"
                                            )
                                            ->orWhere(
                                                'lot_name',
                                                'like',
                                                "%{$search}%"
                                            );

                                    }
                                );

                        }
                    );

                }
            )

            // Lot Filter
            ->when(
                $lotId,
                function ($query) use ($lotId) {

                    $query->where(
                        'lot_id',
                        $lotId
                    );

                }
            )

            // Activity Type Filter
            ->when(
                $activityType,
                function ($query) use ($activityType) {

                    $query->where(
                        'activity_type',
                        $activityType
                    );

                }
            )

            // Date Filter
            ->when(
                $date,
                function ($query) use ($date) {

                    $query->whereDate(
                        'scheduled_date',
                        $date
                    );

                }
            )
->when(
    $dateFilter === 'today',
    function ($query) {

        $query->whereDate(
            'scheduled_date',
            today()
        );

    }
)

->when(
    $dateFilter === 'next7',
    function ($query) {

        $query->whereBetween(
            'scheduled_date',
            [
                today(),
                today()->addDays(7),
            ]
        );

    }
)

->when(
    $dateFilter === 'month',
    function ($query) {

        $query
            ->whereYear(
                'scheduled_date',
                today()->year
            )
            ->whereMonth(
                'scheduled_date',
                today()->month
            );

    }
)
            ->orderBy(
                'scheduled_date'
            )
            ->paginate(10)
            ->withQueryString();


    // AJAX request:
    // only return the table rows + pagination
    if ($request->ajax()) {

        return response()->json([
            'html' => view(
                'activities.partials.rows',
                compact(
                    'activities'
                )
            )->render(),

            'pagination' => view(
                'components.table-pagination',
                [
                    'paginator' => $activities,
                    'ajax' => true,
                ]
            )->render(),

            'status' => $status,
        ]);

    }


    // Data needed for the Lot dropdown
    $lots =
        Lot::select(
            'id',
            'lot_tag',
            'lot_name'
        )
            ->orderBy(
                'lot_tag'
            )
            ->get();


    // Data needed for the Activity Type dropdown
    $activityTypes =
        Activity::query()
            ->whereNotNull(
                'activity_type'
            )
            ->distinct()
            ->orderBy(
                'activity_type'
            )
            ->pluck(
                'activity_type'
            );


    return view(
        'activities.index',
        compact(
            'activities',
            'status',
            'search',
            'lots',
            'activityTypes'
        )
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

public function edit(Activity $activity)
{
    $activity->load('lot');

    return view(
        'activities.edit',
        compact('activity')
    );
}

public function create(Request $request)
{
    $selectedLot =
        $request->filled('lot')
            ? Lot::select(
                'id',
                'lot_tag',
                'lot_name'
            )->findOrFail($request->lot)
            : null;

    $lots =
        Lot::select(
            'id',
            'lot_tag',
            'lot_name'
        )
            ->orderBy('lot_tag')
            ->get();

    return view(
        'activities.create',
        compact(
            'selectedLot',
            'lots'
        )
    );
}

public function store(Request $request)
{
    $validated =
        $request->validate([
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

            'scheduled_date' => [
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

    if (
        $request->input('from') ===
        'map'
    ) {

        return redirect()
            ->route(
                'map.index',
                [
                    'action' =>
                        'view',

                    'lot' =>
                        $request->input(
                            'return_lot'
                        ),
                ]
            )
            ->with(
                'success',
                'Activity scheduled successfully.'
            );
    }

    return redirect()
        ->route(
            'activities.index'
        )
        ->with(
            'success',
            'Activity scheduled successfully.'
        );
}

public function update(
    Request $request,
    Activity $activity
) {
    $validated =
        $request->validate([
            'updated_at' => ['required', 'date'],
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

            'scheduled_date' => [
                'required',
                'date',
            ],
        ]);

    $conflict = DB::transaction(function () use ($activity, &$validated) {
        $current = Activity::query()->lockForUpdate()->findOrFail($activity->id);

        if ($current->updated_at->toISOString() !== \Illuminate\Support\Carbon::parse($validated['updated_at'])->toISOString()) {
            return true;
        }

        unset($validated['updated_at']);
        $current->update($validated);

        return false;
    });

    if ($conflict) {
        return back()
            ->withInput()
            ->withErrors(['conflict' => 'This activity was changed by someone else. Reload the page before saving.']);
    }

return redirect()
    ->route('activities.index')
    ->with(
        'success',
        'Activity updated successfully.'
    );
}

public function complete(Request $request, Activity $activity)
{
    if ($activity->status !== 'Scheduled') {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Only scheduled activities can be completed.',
            ], 422);
        }

        return redirect()
            ->route('activities.index')
            ->with(
                'error',
                'Only scheduled activities can be completed.'
            );
    }

    $activity->update([
        'status' => 'Completed',
    ]);

    if ($request->expectsJson()) {
        $request->session()->flash('success', 'Activity marked as completed.');

        return response()->json([
            'message' => 'Activity marked as completed.',
        ]);
    }

    return redirect()
        ->route('activities.index')
        ->with(
            'success',
            'Activity marked as completed.'
        );
}

public function cancel(
    Request $request,
    Activity $activity
) {
    if ($activity->status !== 'Scheduled') {
        return redirect()
            ->route('activities.index')
            ->with(
                'error',
                'Only scheduled activities can be cancelled.'
            );
    }

    $activity->update([
        'status' => 'Cancelled',
    ]);

    return redirect()
        ->route('activities.index')
        ->with(
            'success',
            'Activity cancelled successfully.'
        );
}

public function destroy(Activity $activity)
{
    $activity->delete();

    return redirect()
        ->route('activities.index')
        ->with(
            'success',
            'Activity deleted successfully.'
        );
}
}
