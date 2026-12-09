<?php

namespace App\Http\Controllers;

use App\Models\SavingStreak;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SavingStreakController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::now($request->user()->timezone ?: config('app.timezone'))->startOfDay();
        $minimum = (float) ($request->user()->setting?->minimum_saving_streak ?? 10000);
        $activities = SavingStreak::where('user_id', $request->user()->id)
            ->orderByDesc('activity_date')
            ->get();

        $dates = $activities->pluck('activity_date')->map(fn ($date) => $date->format('Y-m-d'))->toArray();
        $current = 0;
        $cursor = $today->copy();
        if (!in_array($cursor->format('Y-m-d'), $dates, true)
            && in_array($cursor->copy()->subDay()->format('Y-m-d'), $dates, true)) {
            $cursor->subDay();
        }
        while (in_array($cursor->format('Y-m-d'), $dates, true)) {
            $current++;
            $cursor->subDay();
        }

        $longest = 0;
        $run = 0;
        $previous = null;
        foreach ($activities->sortBy('activity_date') as $activity) {
            if ($previous && $previous->copy()->addDay()->isSameDay($activity->activity_date)) {
                $run++;
            } else {
                $run = 1;
            }
            $longest = max($longest, $run);
            $previous = $activity->activity_date->copy();
        }

        $monthStart = $today->copy()->startOfMonth();
        $monthActivities = $activities->filter(fn ($activity) => $activity->activity_date->gte($monthStart));
        $consistency = $today->day > 0
            ? round(($monthActivities->count() / $today->day) * 100, 1)
            : 0;

        return view('saving-streak.index', [
            'activities' => $activities,
            'dates' => $dates,
            'current' => $current,
            'longest' => $longest,
            'totalDays' => $activities->count(),
            'totalAmount' => (float) $activities->sum('amount'),
            'monthlyDays' => $monthActivities->count(),
            'consistency' => min(100, $consistency),
            'minimum' => $minimum,
            'today' => $today,
        ]);
    }
}
