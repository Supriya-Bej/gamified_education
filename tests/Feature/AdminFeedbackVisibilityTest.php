<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\FeedbackManagementController;
use App\Http\Controllers\StudentFeedbackController;
use App\Models\Feedback;
use App\Models\UserRegister;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminFeedbackVisibilityTest extends TestCase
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

    public function test_admin_hiding_feedback_does_not_remove_it_from_the_student_history(): void
    {
        $admin = $this->user('admin', 'admin@example.test');
        $student = $this->user('student', 'student@example.test');
        $feedback = Feedback::create([
            'user_id' => $student->id,
            'category' => 'general',
            'message' => 'Keep this feedback visible to the student.',
            'status' => 'new',
        ]);

        $this->actingAs($admin, 'admin')
            ->delete(route('admin.feedback.destroy', $feedback))
            ->assertSessionHas('success', 'Feedback removed from the admin list.');

        $this->assertNotNull($feedback->fresh()->admin_hidden_at);

        $this->actingAs($student, 'student');
        $studentView = app(StudentFeedbackController::class)->index();
        $this->assertCount(1, $studentView->getData()['myFeedback']);
        $this->assertSame(
            $feedback->id,
            $studentView->getData()['myFeedback']->first()->id
        );

        $adminView = app(FeedbackManagementController::class)->index(
            Request::create(route('admin.feedback.index'), 'GET')
        );
        $this->assertSame(0, $adminView->getData()['feedbacks']->total());
    }

    private function user(string $role, string $email): UserRegister
    {
        return UserRegister::create([
            'name' => ucfirst($role).' User',
            'email' => $email,
            'password' => Hash::make('password'),
            'role' => $role,
        ]);
    }
}
