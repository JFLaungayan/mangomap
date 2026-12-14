<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Lot;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    public function data(Request $request)
    {
        $upcomingPeriod = $request->get(
            'upcoming_period',
            '7days'
        );

        $recentPeriod = $request->get(
            'recent_period',
            'month'
        );

        $statisticsPeriod = $request->get(
            'statistics_period',
            'month'
        );

        return response()->json([
            'summary' => $this->getSummary(),

            'upcoming' => $this->getUpcomingActivities(
                $upcomingPeriod
            ),

            'recent' => $this->getRecentActivities(
                $recentPeriod
            ),

            'statistics' => $this->getActivityStatistics(
                $statisticsPeriod
            ),
        ]);
    }


    private function getSummary()
    {
        return [
            'total_lots' => Lot::count(),

            'active_lots' => Lot::where(
                'status',
                'Active'
            )->count(),

            'scheduled_activities' => Activity::where(
                'status',
                'Scheduled'
            )->count(),

            'completed_activities' => Activity::where(
                'status',
                'Completed'
            )->count(),
        ];
    }


    private function getUpcomingActivities($period)
    {
        $today = Carbon::today();

        $query = Activity::with([
            'lot',
            'assignee',
        ])
            ->where('status', 'Scheduled')
            ->whereDate(
                'scheduled_date',
                '>=',
                $today
            );

        switch ($period) {

            case 'today':

                $query->whereDate(
                    'scheduled_date',
                    $today
                );

                break;

            case 'month':

                $query->whereBetween(
                    'scheduled_date',
                    [
                        $today,
                        $today->copy()->endOfMonth(),
                    ]
                );

                break;

            case '7days':
            default:

                $query->whereBetween(
                    'scheduled_date',
                    [
                        $today,
                        $today->copy()->addDays(6),
                    ]
                );

                break;
        }

        return $query
            ->orderBy('scheduled_date')
            ->orderBy('start_time')
            ->limit(5)
            ->get()
            ->map(function ($activity) {

                return [
                    'activity' => $activity->activity_type,
                    'lot' => $activity->lot?->lot_tag ?? '—',
                    'date' => Carbon::parse(
                        $activity->scheduled_date
                    )->format('M d, Y'),
                    'time' => $activity->start_time && $activity->end_time
                        ? substr($activity->start_time, 0, 5).' - '.substr($activity->end_time, 0, 5)
                        : '—',
                    'assigned_to' => $activity->assignee?->username ?? 'Unassigned',
                ];
            });
    }


    private function getRecentActivities($period)
    {
        $today = Carbon::today();

        $query = Activity::with('lot')
            ->whereDate(
                'scheduled_date',
                '<=',
                $today
            );

        switch ($period) {

            case 'today':

                $query->whereDate(
                    'scheduled_date',
                    $today
                );

                break;

            case '7days':

                $query->whereBetween(
                    'scheduled_date',
                    [
                        $today->copy()->subDays(6),
                        $today,
                    ]
                );

                break;

            case 'month':
            default:

                $query->whereBetween(
                    'scheduled_date',
                    [
                        $today->copy()->startOfMonth(),
                        $today,
                    ]
                );

                break;
        }

        return $query
            ->whereIn(
                'status',
                [
                    'Completed',
                    'Cancelled',
                ]
            )
            ->orderByDesc('scheduled_date')
            ->limit(5)
            ->get()
            ->map(function ($activity) {

                return [
                    'activity' => $activity->activity_type,
                    'lot' => $activity->lot?->lot_tag ?? '—',
                    'date' => Carbon::parse(
                        $activity->scheduled_date
                    )->format('M d, Y'),
                    'status' => $activity->status,
                ];
            });
    }


    private function getActivityStatistics($period)
    {
        $today = Carbon::today();

        $query = Activity::query();

        switch ($period) {

            case 'today':

                $query->whereDate(
                    'scheduled_date',
                    $today
                );

                break;

            case '7days':

                $query->whereBetween(
                    'scheduled_date',
                    [
                        $today,
                        $today->copy()->addDays(6),
                    ]
                );

                break;

            case 'month':
            default:

                $query->whereBetween(
                    'scheduled_date',
                    [
                        $today->copy()->startOfMonth(),
                        $today->copy()->endOfMonth(),
                    ]
                );

                break;
        }

        return [
            'scheduled' => (clone $query)
                ->where('status', 'Scheduled')
                ->count(),

            'completed' => (clone $query)
                ->where('status', 'Completed')
                ->count(),

            'cancelled' => (clone $query)
                ->where('status', 'Cancelled')
                ->count(),
        ];
    }
}