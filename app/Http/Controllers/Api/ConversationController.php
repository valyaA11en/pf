<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = auth()->user();
        $limit = $request->query('limit');
        $limit = $limit !== null ? max(5, min((int) $limit, 200)) : null;

        $submissions = Submission::query()
            ->select(['id', 'student_id', 'task_id', 'updated_at'])
            ->with([
                'student:id,name,role',
                'task:id,title,teacher_id',
                'task.teacher:id,name,role',
                'latestMessage',
            ])
            ->when($user->isTeacher(), fn($q) => $q->whereHas('task', fn($t) => $t->where('teacher_id', $user->id)))
            ->when($user->isStudent(), fn($q) => $q->where('student_id', $user->id))
            ->orderBy('updated_at', 'desc')
            ->when($limit, fn($q) => $q->limit($limit))
            ->get();

        $data = $submissions->map(function ($submission) use ($user) {
            $partner = $user->isTeacher() ? $submission->student : $submission->task->teacher;
            $lastMessage = $submission->latestMessage;

            return [
                'id' => $submission->id,
                'name' => $partner?->name ?? 'Unknown',
                'role' => $partner?->role ?? 'unknown',
                'task_title' => $submission->task?->title,
                'lastMessage' => $lastMessage?->content,
                'lastMessageId' => $lastMessage?->id,
                'lastMessageAt' => $lastMessage?->created_at,
                'updatedAt' => $submission->updated_at,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data,
        ], 200, [], JSON_INVALID_UTF8_SUBSTITUTE);
    }

    public function messages(Request $request, Submission $submission): JsonResponse
    {
        $this->authorizeSubmission($submission);

        $afterId = (int) $request->query('after_id', 0);
        $limit = $request->query('limit');
        $limit = $limit !== null ? max(1, min((int) $limit, 500)) : null;

        $query = $submission->messages()
            ->select(['id', 'submission_id', 'user_id', 'content', 'created_at'])
            ->with('user:id,name,role')
            ->orderBy('created_at', 'asc')
            ->when($afterId > 0, fn($q) => $q->where('id', '>', $afterId))
            ->when($limit, fn($q) => $q->limit($limit));

        $messages = $query->get()
            ->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'text' => $msg->content,
                    'sender' => $msg->user_id === auth()->id() ? 'me' : 'other',
                    'sender_name' => $msg->user->name,
                    'sender_role' => $msg->user->role,
                    'created_at' => $msg->created_at,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $messages,
            'meta' => [
                'last_id' => $messages->last()['id'] ?? $afterId,
            ],
        ], 200, [], JSON_INVALID_UTF8_SUBSTITUTE);
    }

    public function storeMessage(Request $request, Submission $submission): JsonResponse
    {
        $this->authorizeSubmission($submission);

        $validated = $request->validate([
            'text' => 'required|string|max:2000',
        ]);

        $message = $submission->messages()->create([
            'user_id' => auth()->id(),
            'content' => $validated['text'],
            'type' => 'text',
        ]);
        $submission->touch();

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $message->id,
                'text' => $message->content,
                'sender' => 'me',
                'sender_name' => auth()->user()->name,
                'sender_role' => auth()->user()->role,
                'created_at' => $message->created_at,
            ],
        ], 201, [], JSON_INVALID_UTF8_SUBSTITUTE);
    }

    public function createConversation(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'participant_id' => 'required|exists:users,id',
        ]);

        $user = auth()->user();
        $participantId = (int) $validated['participant_id'];

        $submission = Submission::query()
            ->where(function ($q) use ($user, $participantId) {
                $q->where('student_id', $user->id)->whereHas('task', fn($t) => $t->where('teacher_id', $participantId));
            })
            ->orWhere(function ($q) use ($user, $participantId) {
                $q->where('student_id', $participantId)->whereHas('task', fn($t) => $t->where('teacher_id', $user->id));
            })
            ->first();

        if (!$submission) {
            return response()->json([
                'success' => false,
                'message' => 'Нет сдач для создания диалога',
            ], 404);
        }

        $partner = $user->id === $submission->student_id ? $submission->task->teacher : $submission->student;

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $submission->id,
                'name' => $partner?->name ?? 'Unknown',
                'role' => $partner?->role ?? 'unknown',
                'task_title' => $submission->task?->title,
                'lastMessage' => null,
                'lastMessageId' => null,
                'lastMessageAt' => null,
                'updatedAt' => $submission->updated_at,
            ],
        ], 201, [], JSON_INVALID_UTF8_SUBSTITUTE);
    }

    private function authorizeSubmission(Submission $submission): void
    {
        $user = auth()->user();
        $isStudent = $user->id === $submission->student_id;
        $isTeacher = $user->isTeacher() && $submission->task->teacher_id === $user->id;

        if (!$isStudent && !$isTeacher) {
            abort(403, 'Доступ запрещен');
        }
    }
}
