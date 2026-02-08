<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Submission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * MessageController - API контроллер для управления сообщениями чата
 */
class MessageController extends Controller
{
    /**
     * Получить сообщения по сдаче
     * GET /api/submissions/:submissionId/messages
     */
    public function bySubmission(int $submissionId): JsonResponse
    {
        try {
            $submission = Submission::with('task')->findOrFail($submissionId);
            if (!$submission->task) {
                return response()->json([
                    'success' => false,
                    'message' => 'Задание не найдено',
                ], 404, [], JSON_INVALID_UTF8_SUBSTITUTE);
            }

            // Проверка доступа
            $isStudent = auth()->id() === $submission->student_id;
            $isTeacher = auth()->id() === $submission->task->teacher_id;

            if (!$isStudent && !$isTeacher) {
                return response()->json([
                    'success' => false,
                    'message' => 'Доступ запрещен',
                ], 403);
            }

            $messages = $submission->messages()
                ->with('user:id,name,role')
                ->orderBy('created_at', 'asc')
                ->get()
                ->map(function ($msg) {
                    $senderName = $msg->user?->name ?? 'Unknown';
                    $senderRole = $msg->user?->role ?? 'unknown';
                    return [
                        'id' => $msg->id,
                        'content' => $msg->content,
                        'sender_id' => $msg->user_id,
                        'sender_name' => $senderName,
                        'sender_role' => $senderRole,
                        'sender_initials' => $this->getInitials($senderName),
                        'created_at' => $msg->created_at,
                        'type' => $msg->type,
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $messages,
            ], 200, [], JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении сообщений',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Создать сообщение
     * POST /api/submissions/:submissionId/messages
     */
    public function store(Request $request, int $submissionId): JsonResponse
    {
        try {
            $submission = Submission::with('task')->findOrFail($submissionId);
            if (!$submission->task) {
                return response()->json([
                    'success' => false,
                    'message' => 'Задание не найдено',
                ], 404, [], JSON_INVALID_UTF8_SUBSTITUTE);
            }

            // Проверка доступа
            $isStudent = auth()->id() === $submission->student_id;
            $isTeacher = auth()->id() === $submission->task->teacher_id;

            if (!$isStudent && !$isTeacher) {
                return response()->json([
                    'success' => false,
                    'message' => 'Доступ запрещен',
                ], 403);
            }

            $validated = $request->validate([
                'content' => 'required|string|max:2000',
                'type' => 'nullable|in:text,feedback,system',
            ]);

            $message = $submission->messages()->create([
                'user_id' => auth()->id(),
                'content' => $validated['content'],
                'type' => $validated['type'] ?? 'text',
            ]);
            $submission->touch();

            return response()->json([
                'success' => true,
                'message' => 'Сообщение отправлено',
                'data' => [
                    'id' => $message->id,
                    'content' => $message->content,
                    'sender_id' => $message->user_id,
                    'sender_name' => auth()->user()->name ?? 'Unknown',
                    'sender_role' => auth()->user()->role ?? 'unknown',
                    'sender_initials' => $this->getInitials(auth()->user()->name ?? ''),
                    'created_at' => $message->created_at,
                    'type' => $message->type,
                ],
            ], 201, [], JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при отправке сообщения',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Удалить сообщение
     * DELETE /api/messages/:id
     */
    public function destroy(int $messageId): JsonResponse
    {
        try {
            $message = Message::findOrFail($messageId);

            // Только автор может удалить
            if ($message->user_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Вы можете удалять только свои сообщения',
                ], 403);
            }

            $message->delete();

            return response()->json([
                'success' => true,
                'message' => 'Сообщение удалено',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при удалении сообщения',
            ], 500);
        }
    }

    private function getInitials(string $name): string
    {
        $parts = explode(' ', $name);
        $first = $parts[0] ?? '';
        $second = $parts[1] ?? '';
        $initials = mb_substr($first, 0, 1, 'UTF-8')
            . ($second !== '' ? mb_substr($second, 0, 1, 'UTF-8') : '');

        return mb_strtoupper($initials, 'UTF-8');
    }
}
