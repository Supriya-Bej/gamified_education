<?php

namespace Tests\Feature;

use App\Models\Feedback;
use App\Models\UserRegister;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StudentFeedbackDeleteTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('user_registers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('student');
            $table->timestamps();
        });

        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('category', 30)->default('general');
            $table->unsignedTinyInteger('rating')->nullable();
            $table->text('message');
            $table->string('status', 10)->default('new');
            $table->timestamp('admin_hidden_at')->nullable();
            $table->timestamps();
        });
    }

    public function test_student_can_delete_own_feedback_from_both_panels(): void
    {
        $student = $this->user('student@example.test');
        $feedback = $this->feedback($student);

        $this->actingAs($student, 'student')
            ->delete(route('student.feedback.destroy', $feedback))
            ->assertRedirect(route('student.feedback'))
            ->assertSessionHas('success', 'Your feedback was deleted.');

        $this->assertDatabaseMissing('feedbacks', ['id' => $feedback->id]);
    }

    public function test_student_cannot_delete_another_students_feedback(): void
    {
        $owner = $this->user('owner@example.test');
        $anotherStudent = $this->user('another@example.test');
        $feedback = $this->feedback($owner);

        $this->actingAs($anotherStudent, 'student')
            ->delete(route('student.feedback.destroy', $feedback))
            ->assertNotFound();

        $this->assertDatabaseHas('feedbacks', ['id' => $feedback->id]);
    }

    private function user(string $email): UserRegister
    {
        return UserRegister::create([
            'name' => 'Test Student',
            'email' => $email,
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);
    }

    private function feedback(UserRegister $student): Feedback
    {
        return Feedback::create([
            'user_id' => $student->id,
            'category' => 'general',
            'message' => 'Test feedback message',
            'status' => 'new',
        ]);
    }
}
