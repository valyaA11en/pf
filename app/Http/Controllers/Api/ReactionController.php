<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReactionController extends Controller
{
    private const ALLOWED_REACTIONS = [
        'facepalm',
        'fire2',
        'fire3',
        'fire4',
        'fire5',
        'fire5plus',
        'redo',
        'nice',
    ];

    public function setReaction(Request $request, Submission $submission): JsonResponse
    {
        $this->authorizeSubmission($submission);

        $validated = $request->validate([
            'reaction' => 'required|string',
        ]);

        if (!in_array($validated['reaction'], self::ALLOWED_REACTIONS, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Недопустимая реакция',
            ], 422);
        }

        $submission->update([
            'teacher_reaction' => $validated['reaction'],
        ]);

        // отправляем реакцию как сообщение в чат
        $submission->messages()->create([
            'user_id' => auth()->id(),
            'content' => $this->reactionText($validated['reaction']),
            'type' => 'system',
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'submission_id' => $submission->id,
                'reaction' => $submission->teacher_reaction,
            ],
        ]);
    }

    private function authorizeSubmission(Submission $submission): void
    {
        $user = auth()->user();
        if (!$user->isTeacher() || $submission->task->teacher_id !== $user->id) {
            abort(403, 'Доступ запрещен');
        }
    }

    private function reactionText(string $reaction): string
    {
        return match ($reaction) {
            'facepalm' => '😵‍💫 Фейспалм',
            'fire2' => '🔥 Оценка 2',
            'fire3' => '🔥 Оценка 3',
            'fire4' => '🔥 Оценка 4',
            'fire5' => '🔥 Оценка 5',
            'fire5plus' => '🔥 Оценка 5+',
            'redo' => '🔁 На пересдачу',
            'nice' => '💫 Ты молодец',
            default => 'Реакция',
        };
    }
}