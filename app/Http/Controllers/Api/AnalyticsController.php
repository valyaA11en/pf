<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Submission;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AnalyticsController extends Controller
{
    public function dashboard(): JsonResponse
    {
        $user = auth()->user();
        $cacheKey = 'analytics.dashboard.' . $user->id . '.' . $user->role;

        $data = Cache::remember($cacheKey, now()->addSeconds(30), function () use ($user) {
            $tasksQuery = Task::query();
            $submissionsQuery = Submission::query();
            $gradesQuery = Grade::query();

            if ($user->isTeacher()) {
                $tasksQuery->where('teacher_id', $user->id);
                $submissionsQuery->whereHas('task', fn($q) => $q->where('teacher_id', $user->id));
                $gradesQuery->where('teacher_id', $user->id);
            }

            $totalTasks = $tasksQuery->count();
            $submitted = $submissionsQuery->where('is_submitted', true)->count();
            $reviewed = $gradesQuery->count();
            $avgGrade = $gradesQuery->avg('grade') ?? 0;

            return [
                'total' => $totalTasks,
                'submitted' => $submitted,
                'reviewed' => $reviewed,
                'avg_grade' => round($avgGrade, 2),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function submissions(Request $request): JsonResponse
    {
        $user = auth()->user();
        $start = $request->get('start_date')
            ? Carbon::parse($request->get('start_date'))->startOfDay()
            : Carbon::now()->subDays(6)->startOfDay();
        $end = $request->get('end_date')
            ? Carbon::parse($request->get('end_date'))->endOfDay()
            : Carbon::now()->endOfDay();

        $cacheKey = 'analytics.submissions.' . $user->id . '.' . $user->role . '.' . $start->format('Ymd') . '.' . $end->format('Ymd');

        $data = Cache::remember($cacheKey, now()->addSeconds(30), function () use ($user, $start, $end) {
            $query = Submission::whereBetween('submitted_at', [$start, $end]);
            if ($user->isTeacher()) {
                $query->whereHas('task', fn($q) => $q->where('teacher_id', $user->id));
            }

            $days = collect();
            $cursor = $start->copy();
            while ($cursor->lte($end)) {
                $days->push($cursor->format('Y-m-d'));
                $cursor->addDay();
            }

            $counts = $query->get()->groupBy(fn($s) => $s->submitted_at?->format('Y-m-d'))
                ->map(fn($items) => $items->count());

            return $days->map(fn($day) => [
                'day' => $day,
                'count' => $counts->get($day, 0),
            ]);
        });

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function grades(): JsonResponse
    {
        $user = auth()->user();
        $cacheKey = 'analytics.grades.' . $user->id . '.' . $user->role;

        $data = Cache::remember($cacheKey, now()->addSeconds(30), function () use ($user) {
            $query = Grade::query();
            if ($user->isTeacher()) {
                $query->where('teacher_id', $user->id);
            }

            $grades = $query->pluck('grade');
            $buckets = [
                ['grade' => '90-100', 'min' => 90, 'max' => 100],
                ['grade' => '80-89', 'min' => 80, 'max' => 89],
                ['grade' => '70-79', 'min' => 70, 'max' => 79],
                ['grade' => '60-69', 'min' => 60, 'max' => 69],
                ['grade' => '< 60', 'min' => 0, 'max' => 59],
            ];

            return collect($buckets)->map(function ($bucket) use ($grades) {
                $count = $grades->filter(fn($g) => $g >= $bucket['min'] && $g <= $bucket['max'])->count();
                return [
                    'grade' => $bucket['grade'],
                    'count' => $count,
                ];
            });
        });

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}
