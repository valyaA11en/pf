<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ConversationsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_sees_conversations_with_last_message(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $student = User::factory()->create(['role' => 'student']);

        $task = Task::create([
            'teacher_id' => $teacher->id,
            'title' => 'Essay',
            'description' => 'Write an essay',
            'instructions' => null,
            'due_date' => now()->addDay(),
            'max_grade' => 100,
            'is_active' => true,
        ]);

        $submission = Submission::create([
            'task_id' => $task->id,
            'student_id' => $student->id,
            'is_submitted' => true,
            'submitted_at' => now(),
        ]);

        Message::create([
            'submission_id' => $submission->id,
            'user_id' => $student->id,
            'content' => 'Hello teacher',
            'type' => 'text',
        ]);

        Sanctum::actingAs($teacher);

        $this->getJson('/api/conversations')
            ->assertOk()
            ->assertJsonFragment([
                'id' => $submission->id,
                'name' => $student->name,
                'lastMessage' => 'Hello teacher',
            ]);
    }

    public function test_conversation_messages_are_protected(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $student = User::factory()->create(['role' => 'student']);
        $outsider = User::factory()->create(['role' => 'student']);

        $task = Task::create([
            'teacher_id' => $teacher->id,
            'title' => 'Lab',
            'description' => 'Finish lab',
            'instructions' => null,
            'due_date' => now()->addDay(),
            'max_grade' => 100,
            'is_active' => true,
        ]);

        $submission = Submission::create([
            'task_id' => $task->id,
            'student_id' => $student->id,
            'is_submitted' => true,
            'submitted_at' => now(),
        ]);

        Message::create([
            'submission_id' => $submission->id,
            'user_id' => $student->id,
            'content' => 'Private',
            'type' => 'text',
        ]);

        Sanctum::actingAs($outsider);

        $this->getJson("/api/conversations/{$submission->id}/messages")
            ->assertStatus(403);
    }
}
