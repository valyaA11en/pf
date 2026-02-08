<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index(): JsonResponse
    {
        $groups = Group::with('students')
            ->when(auth()->user()->isTeacher(), fn($q) => $q->where('teacher_id', auth()->id()))
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $groups,
        ]);
    }

    public function show(Group $group): JsonResponse
    {
        $this->authorizeGroup($group);

        return response()->json([
            'success' => true,
            'data' => $group->load('students'),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        if (!auth()->user()->isTeacher()) {
            return response()->json([
                'success' => false,
                'message' => 'Только педагоги могут создавать группы',
            ], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'nullable|string|max:255',
            'year' => 'nullable|string|max:50',
            'room' => 'nullable|string|max:50',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'days_per_week' => 'nullable|integer|min:1|max:7',
            'is_active' => 'nullable|boolean',
        ]);

        $group = Group::create([
            ...$validated,
            'teacher_id' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'data' => $group->load('students'),
        ], 201);
    }

    public function update(Request $request, Group $group): JsonResponse
    {
        $this->authorizeGroup($group);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'subject' => 'sometimes|nullable|string|max:255',
            'year' => 'sometimes|nullable|string|max:50',
            'room' => 'sometimes|nullable|string|max:50',
            'start_time' => 'sometimes|nullable|date_format:H:i',
            'end_time' => 'sometimes|nullable|date_format:H:i',
            'days_per_week' => 'sometimes|integer|min:1|max:7',
            'is_active' => 'sometimes|boolean',
        ]);

        $group->update($validated);

        return response()->json([
            'success' => true,
            'data' => $group->load('students'),
        ]);
    }

    public function destroy(Group $group): JsonResponse
    {
        $this->authorizeGroup($group);

        $group->delete();

        return response()->json([
            'success' => true,
            'message' => 'Группа удалена',
        ]);
    }

    public function addStudent(Request $request, Group $group): JsonResponse
    {
        $this->authorizeGroup($group);

        $validated = $request->validate([
            'student_id' => 'required|exists:users,id',
        ]);

        $student = User::findOrFail($validated['student_id']);
        if (!$student->isStudent()) {
            return response()->json([
                'success' => false,
                'message' => 'Можно добавить только студента',
            ], 422);
        }

        $group->students()->syncWithoutDetaching([$student->id]);

        return response()->json([
            'success' => true,
            'data' => $group->load('students'),
        ]);
    }

    private function authorizeGroup(Group $group): void
    {
        if (!auth()->user()->isTeacher() || $group->teacher_id !== auth()->id()) {
            abort(403, 'Доступ запрещен');
        }
    }
}