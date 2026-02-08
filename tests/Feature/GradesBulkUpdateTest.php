<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class GradesBulkUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_bulk_grade_creates_grades_for_submissions(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $studentA = User::factory()->create(['role' => 'student']);
        $studentB = User::factory()->create(['role' => 'student']);

        $task = Task::create([
            'teacher_id' => $teacher->id,
            'title' => 'Quiz',
            'description' => 'Weekly quiz',
            'instructions' => null,
            'due_date' => now()->addDay(),
            'max_grade' => 100,
            'is_active' => true,
        ]);

        $submissionA = Submission::create([
            'task_id' => $task->id,
            'student_id' => $studentA->id,
            'is_submitted' => true,
            'submitted_at' => now(),
        ]);

        $submissionB = Submission::create([
            'task_id' => $task->id,
            'student_id' => $studentB->id,
            'is_submitted' => true,
            'submitted_at' => now(),
        ]);

        Sanctum::actingAs($teacher);

        $this->postJson('/api/grades/bulk', [
            'submission_ids' => [$submissionA->id, $submissionB->id],
            'grade' => 85,
            'feedback' => 'Good work',
        ])
            ->assertOk()
            ->assertJsonPath('data.created', 2);

        $this->assertDatabaseHas('grades', [
            'submission_id' => $submissionA->id,
            'grade' => 85,
        ]);
        $this->assertDatabaseHas('grades', [
            'submission_id' => $submissionB->id,
            'grade' => 85,
        ]);
    }

    public function test_bulk_feedback_skips_ungraded_submissions(): void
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

        Grade::create([
            'submission_id' => $submission->id,
            'teacher_id' => $teacher->id,
            'grade' => 70,
            'feedback' => 'Initial',
            'graded_at' => now(),
        ]);

        Sanctum::actingAs($teacher);

        $response = $this->postJson('/api/grades/bulk', [
            'submission_ids' => [$submission->id],
            'feedback' => 'Updated feedback',
        ])->assertOk();

        $response->assertJsonPath('data.updated', 1);
        $this->assertDatabaseHas('grades', [
            'submission_id' => $submission->id,
            'feedback' => 'Updated feedback',
        ]);
    }
}
