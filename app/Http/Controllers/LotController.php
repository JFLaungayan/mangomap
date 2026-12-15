<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lot;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LotController extends Controller
{
public function index(Request $request)
{
    $query = Lot::query()
        ->select(
            'id',
            'lot_tag',
            'lot_name',
            'tree_count',
            'description',
            'status',
            'created_at'
        );

    if ($request->filled('search')) {
        $search = trim($request->search);

        $query->where(function ($query) use ($search) {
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
                )
                ->orWhere(
                    'description',
                    'like',
                    "%{$search}%"
                );
        });
    }

    if ($request->filled('status')) {
        $query->where(
            'status',
            $request->status
        );
    }

    if ($request->filled('sort')) {

        if ($request->sort === 'asc') {

            $query->orderBy(
                'lot_tag',
                'asc'
            );

        } elseif ($request->sort === 'desc') {

            $query->orderBy(
                'lot_tag',
                'desc'
            );

        } else {

            $query->orderBy(
                'id',
                'asc'
            );

        }

    } else {

        $query->orderBy(
            'id',
            'asc'
        );

    }

    $lots =
        $query
            ->paginate(10)
            ->withQueryString();


    if ($request->ajax()) {
        return response()->json([
            'html' => view(
                'lots.partials.rows',
                compact('lots')
            )->render(),

            'pagination' => view(
                'components.table-pagination',
                [
                    'paginator' => $lots,
                    'ajax' => true,
                ]
            )->render(),

            'count' => $lots->total(),
        ]);
    }


    $statuses = Lot::query()
        ->whereNotNull('status')
        ->where('status', '!=', '')
        ->distinct()
        ->orderBy('status')
        ->pluck('status');


    return view(
        'lots.index',
        compact(
            'lots',
            'statuses'
        )
    );
}
public function store(Request $request)
{
    $validated = $request->validate([
        'lot_tag' => ['required', 'string', 'max:30', Rule::unique('lots', 'lot_tag')],
        'lot_name' => ['required', 'string', 'max:255', Rule::unique('lots', 'lot_name')],
        'tree_count' => ['required', 'integer', 'min:0'],
        'description' => 'nullable|string|max:500',
        'status' => 'required|in:Active,Inactive',

        'coordinates' => 'required|array|min:3',
        'coordinates.*.lat' => 'required|numeric',
        'coordinates.*.lng' => 'required|numeric',

    ]);

    $lot = Lot::create([
        'lot_tag' => $validated['lot_tag'],
        'lot_name' => $validated['lot_name'],
        'tree_count' => $validated['tree_count'],
        'description' => $validated['description'] ?? null,
        'status' => $validated['status'],
        'coordinates' => $validated['coordinates'],
    ]);

    return response()->json([
        'message' => 'Lot created successfully.',
        'lot' => $lot,
    ], 201);
}

public function update(Request $request, Lot $lot)
{
    $validated = $request->validate([
        'updated_at' => ['required', 'date'],
'lot_tag' => [
    'required',
    'string',
    'max:30',
    Rule::unique('lots', 'lot_tag')
        ->ignore($lot->id),
],

'lot_name' => [
    'required',
    'string',
    'max:255',
    Rule::unique('lots', 'lot_name')
        ->ignore($lot->id),
],
        'tree_count' => ['required', 'integer', 'min:0'],
        'description' => 'nullable|string|max:500',
        'status' => 'required|in:Active,Inactive',

        'coordinates' => 'required|array|min:3',
        'coordinates.*.lat' => 'required|numeric',
        'coordinates.*.lng' => 'required|numeric',

    ]);

    $conflict = DB::transaction(function () use ($lot, &$validated) {
        $current = Lot::query()->lockForUpdate()->findOrFail($lot->id);

        if ($current->updated_at->toISOString() !== \Illuminate\Support\Carbon::parse($validated['updated_at'])->toISOString()) {
            return true;
        }

        $current->update(collect($validated)->except(['updated_at'])->all());

        return false;
    });

    if ($conflict) {
        return response()->json([
            'message' => 'This lot was changed by someone else. Reload the lot before saving.',
            'conflict' => true,
        ], 409);
    }

    return response()->json([
        'message' => 'Lot Updated Successfully',
        'lot' => '$lot'
    ]);
}

public function mapLots()
{
    $lots = Lot::with([
        'activities' => function ($query) {
            $query
                ->with('assignee:id,username')
                ->select(
                    'id',
                    'lot_id',
                    'activity_type',
                    'title',
                    'description',
                    'status',
                    'scheduled_date',
                    'start_time',
                    'end_time',
                    'assigned_to',
                    'updated_at'
                )
                ->where(
                    'status',
                    'Scheduled'
                )
                ->orderBy(
                    'scheduled_date'
                )
                ->orderBy('start_time');
        },
    ])
        ->select(
            'id',
            'lot_tag',
            'lot_name',
            'tree_count',
            'description',
            'status',
            'coordinates',
            'updated_at'
        )
        ->get();

    return response()->json($lots);
}
}
