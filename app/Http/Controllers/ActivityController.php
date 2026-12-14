<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Lot;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ActivityController extends Controller
{
private const ACTIVITY_TYPE_GROUPS = [
    'Orchard Preparation' => [
        'Orchard sanitation',
        'Soil and leaf sampling',
        'Canopy pruning',
        'Post-harvest pruning',
        'Fertilizer application',
        'Irrigation management',
    ],
    'Flowering and Fruit Development' => [
        'Flush monitoring',
        'Flower induction',
        'Flowering monitoring',
        'Pest and disease scouting',
        'Integrated pest management',
        'Fruit set monitoring',
        'Fruit bagging',
    ],
    'Harvest and Post-harvest' => [
        'Harvesting',
        'Fruit collection and handling',
        'Latex removal and washing',
        'Sorting and grading',
        'Post-harvest treatment',
        'Packaging and storage',
    ],
    'General Activities' => [
        'Fertilization',
        'Irrigation',
        'Pruning',
        'Pest Control',
        'Disease Treatment',
        'Weeding',
        'Inspection',
        'Maintenance',
        'Other',
    ],
];

public function calendar(Request $request)
{
    return redirect()->route('activities.index', $request->query());
}

public function index(Request $request)
{
    $request->validate([
        'month' => ['nullable', 'date_format:Y-m'],
    ]);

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
        'All',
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


    $activityQuery =
        Activity::with([
            'lot',
            'creator',
            'assignee',
        ])
            ->when(
                $status !== 'All',
                fn ($query) => $query->where('status', $status)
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
            ;

    $activities = (clone $activityQuery)
        ->orderBy('scheduled_date')
        ->orderBy('start_time')
        ->paginate(10)
        ->withQueryString();

    $monthStart = Carbon::parse(($request->query('month', today()->format('Y-m')).'-01'))
        ->startOfMonth();
    $monthEnd = $monthStart->copy()->endOfMonth();
    $calendarStart = $monthStart->copy()->startOfWeek(Carbon::MONDAY);
    $calendarEnd = $monthEnd->copy()->endOfWeek(Carbon::SUNDAY);
    $days = collect();
    for ($day = $calendarStart->copy(); $day->lte($calendarEnd); $day->addDay()) {
        $days->push($day->copy());
    }
    $weekdays = collect(range(0, 6))
        ->map(fn (int $offset) => $calendarStart->copy()->addDays($offset)->format('D'));
    $activitiesByDate = (clone $activityQuery)
        ->whereBetween('scheduled_date', [$calendarStart->toDateString(), $calendarEnd->toDateString()])
        ->orderBy('scheduled_date')
        ->orderBy('start_time')
        ->get()
        ->groupBy(fn (Activity $activity) => $activity->scheduled_date->format('Y-m-d'));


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
            'calendar' => view('activities.partials.calendar-grid', compact(
                'activitiesByDate', 'days', 'status', 'monthStart', 'monthEnd', 'weekdays',
                'search', 'lotId', 'activityType', 'date'
            ))->render(),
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
            'activityTypes',
            'lotId',
            'activityType',
            'date',
            'dateFilter',
            'activitiesByDate',
            'days',
            'monthStart',
            'monthEnd',
            'weekdays',
        )
    );
}

public function show(Activity $activity)
{
    $activity->load([
        'lot',
        'creator',
        'assignee',
    ]);

    return view(
        'activities.show',
        compact('activity')
    );
}

public function edit(Activity $activity)
{
    $activity->load('lot');
    $staff = $this->activeStaff();
    $activityTypeGroups = self::ACTIVITY_TYPE_GROUPS;

    return view(
        'activities.edit',
        compact('activity', 'staff', 'activityTypeGroups')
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

    $staff = $this->activeStaff();
    $activityTypeGroups = self::ACTIVITY_TYPE_GROUPS;

    return view(
        'activities.create',
        compact(
            'selectedLot',
            'lots',
            'staff',
            'activityTypeGroups',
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
                'after_or_equal:today',
            ],

            'start_time' => [
                'required',
                'date_format:H:i',
            ],

            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time',
            ],

            'assigned_to' => [
                'required',
                Rule::exists('users', 'id')
                    ->where(fn ($query) => $query
                        ->where('role', 'Staff')
                        ->where('status', 'Active')),
            ],
        ]);

    $created = DB::transaction(function () use ($validated) {
        User::query()
            ->whereKey($validated['assigned_to'])
            ->lockForUpdate()
            ->firstOrFail();

        if ($this->hasScheduleConflict($validated)) {
            return false;
        }

        Activity::create([
            ...$validated,
            'status' => 'Scheduled',
            'remarks' => null,
            'created_by' => auth()->id(),
        ]);

        return true;
    });

    if (!$created) {
        return back()
            ->withInput()
            ->withErrors([
                'assigned_to' => 'This staff member already has an activity scheduled during that time.',
            ]);
    }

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
                    'tab' => 'schedules',
                ]
            )
            ->with(
                'success',
                'Activity scheduled successfully.'
            );
    }

    return redirect()
        ->route('activities.calendar', [
            'month' => Carbon::parse($validated['scheduled_date'])->format('Y-m'),
            'status' => 'Scheduled',
        ])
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
                'after_or_equal:today',
            ],

            'start_time' => [
                'required',
                'date_format:H:i',
            ],

            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time',
            ],

            'assigned_to' => [
                'required',
                Rule::exists('users', 'id')
                    ->where(fn ($query) => $query
                        ->where('role', 'Staff')
                        ->where('status', 'Active')),
            ],
        ]);

    $result = DB::transaction(function () use ($activity, &$validated) {
        User::query()
            ->whereKey($validated['assigned_to'])
            ->lockForUpdate()
            ->firstOrFail();

        $current = Activity::query()->lockForUpdate()->findOrFail($activity->id);

        if ($current->updated_at->toISOString() !== \Illuminate\Support\Carbon::parse($validated['updated_at'])->toISOString()) {
            return 'conflict';
        }

        if ($current->status === 'Scheduled' && $this->hasScheduleConflict($validated, $current->id)) {
            return 'schedule_conflict';
        }

        unset($validated['updated_at']);
        $current->update($validated);

        return 'updated';
    });

    if ($result === 'conflict') {
        return back()
            ->withInput()
            ->withErrors(['conflict' => 'This activity was changed by someone else. Reload the page before saving.']);
    }

    if ($result === 'schedule_conflict') {
        return back()
            ->withInput()
            ->withErrors([
                'assigned_to' => 'This staff member already has an activity scheduled during that time.',
            ]);
    }

return redirect()
    ->route('activities.index')
    ->with(
        'success',
        'Activity updated successfully.'
    );
}

private function activeStaff()
{
    return User::query()
        ->where('role', 'Staff')
        ->where('status', 'Active')
        ->orderBy('username')
        ->get(['id', 'username']);
}

private function hasScheduleConflict(array $schedule, ?int $exceptActivityId = null): bool
{
    return Activity::query()
        ->where('assigned_to', $schedule['assigned_to'])
        ->whereDate('scheduled_date', $schedule['scheduled_date'])
        ->where('status', 'Scheduled')
        ->where('start_time', '<', $schedule['end_time'])
        ->where('end_time', '>', $schedule['start_time'])
        ->when(
            $exceptActivityId !== null,
            fn ($query) => $query->whereKeyNot($exceptActivityId)
        )
        ->exists();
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
