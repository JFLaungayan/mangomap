<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lot;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\LotViewpoint;
use Illuminate\Support\Facades\Storage;

class LotController extends Controller
{
public function index(Request $request)
{
    $query = Lot::query()
        ->select(
            'id',
            'lot_tag',
            'lot_name',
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
        'description' => 'nullable|string|max:500',
        'status' => 'required|in:Active,Inactive',

        'coordinates' => 'required|array|min:3',
        'coordinates.*.lat' => 'required|numeric',
        'coordinates.*.lng' => 'required|numeric',

        'viewpoints' => 'sometimes|array',
        'viewpoints.*.id' => 'required|integer',
        'viewpoints.*.lat' => 'required|numeric',
        'viewpoints.*.lng' => 'required|numeric',
    ]);

    $lot->update(collect($validated)->except('viewpoints')->all());

    foreach ($validated['viewpoints'] ?? [] as $viewpoint) {
        $lot->viewpoints()
            ->whereKey($viewpoint['id'])
            ->update([
                'coordinates' => [
                    'lat' => $viewpoint['lat'],
                    'lng' => $viewpoint['lng'],
                ],
            ]);
    }

    return response()->json([
        'message' => 'Lot Updated Successfully',
        'lot' => '$lot'
    ]);
}

public function mapLots()
{
    $lots = Lot::with([
        'viewpoints',

        'activities' => function ($query) {
            $query
                ->select(
                    'id',
                    'lot_id',
                    'activity_type',
                    'title',
                    'scheduled_date',
                    'status'
                )
                ->where(
                    'status',
                    'Scheduled'
                )
                ->where(
                    'scheduled_date',
                    '>=',
                    now()
                )
                ->orderBy(
                    'scheduled_date'
                )
                ->limit(3);
        },
    ])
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

public function storeViewpoint(
    Request $request,
    Lot $lot
) {
    $validated = $request->validate([
        'lat' => [
            'required',
            'numeric',
        ],

        'lng' => [
            'required',
            'numeric',
        ],

        'image' => [
            'required',
            'image',
            'max:10240',
        ],
    ]);

    $imagePath =
        $validated['image']->store(
            'lot-viewpoints',
            'public'
        );

    $viewpoint =
        $lot->viewpoints()->create([
            'coordinates' => [
                'lat' => $validated['lat'],
                'lng' => $validated['lng'],
            ],

            'image' => $imagePath,
        ]);

    return response()->json([
        'message' =>
            'Viewpoint added successfully.',

        'viewpoint' =>
            $viewpoint,
    ], 201);
}

public function destroyViewpoint(
    Lot $lot,
    LotViewpoint $viewpoint
) {
    abort_unless(
        $viewpoint->lot_id === $lot->id,
        404
    );

    if ($viewpoint->image) {
        Storage::disk('public')
            ->delete(
                $viewpoint->image
            );
    }

    $viewpoint->delete();

    return response()->json([
        'message' =>
            'Viewpoint deleted successfully.',
    ]);
}
}