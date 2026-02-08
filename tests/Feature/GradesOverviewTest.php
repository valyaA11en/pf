<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class GradesOverviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_overview_returns_tasks_and_submissions(): void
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
            'grade' => 92,
            'feedback' => 'Great job',
            'graded_at' => now(),
        ]);

        Sanctum::actingAs($teacher);

        $this->getJson('/api/grades/overview')
            ->assertOk()
            ->assertJsonPath('data.meta.total_submissions', 1)
            ->assertJsonFragment(['id' => $task->id, 'title' => 'Essay']);
    }

    public function test_student_overview_only_returns_own_submissions(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $student = User::factory()->create(['role' => 'student']);
        $otherStudent = User::factory()->create(['role' => 'student']);

        $task = Task::create([
            'teacher_id' => $teacher->id,
            'title' => 'Lab',
            'description' => 'Finish lab',
            'instructions' => null,
            'due_date' => now()->addDay(),
            'max_grade' => 100,
            'is_active' => true,
        ]);

        $ownSubmission = Submission::create([
            'task_id' => $task->id,
            'student_id' => $student->id,
            'is_submitted' => true,
            'submitted_at' => now(),
        ]);

        $otherSubmission = Submission::create([
            'task_id' => $task->id,
            'student_id' => $otherStudent->id,
            'is_submitted' => true,
            'submitted_at' => now(),
        ]);

        Sanctum::actingAs($student);

        $this->getJson('/api/grades/overview')
            ->assertOk()
            ->assertJsonPath('data.meta.total_submissions', 1)
            ->assertJsonCount(1, 'data.submissions')
            ->assertJsonPath('data.submissions.0.id', $ownSubmission->id)
            ->assertJsonPath('data.submissions.0.student_id', $student->id);
    }
}
