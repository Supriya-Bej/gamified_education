<?php

namespace Tests\Feature;

use App\Models\UserRegister;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StudentCharacterStyleTest extends TestCase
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
            $table->string('character_style', 10)->default('neutral');
            $table->timestamps();
        });
    }

    public function test_student_can_choose_a_dashboard_character_style(): void
    {
        $student = $this->student();

        $this->actingAs($student, 'student')
            ->put(route('student.profile.update'), [
                'name' => $student->name,
                'email' => $student->email,
                'character_style' => 'girl',
            ])
            ->assertRedirect(route('student.profile'))
            ->assertSessionHas('success', 'Profile updated successfully!');

        $this->assertSame('girl', $student->fresh()->character_style);
    }

    public function test_student_cannot_save_an_unsupported_character_style(): void
    {
        $student = $this->student();

        $this->actingAs($student, 'student')
            ->from(route('student.profile'))
            ->put(route('student.profile.update'), [
                'name' => $student->name,
                'email' => $student->email,
                'character_style' => 'unknown',
            ])
            ->assertRedirect(route('student.profile'))
            ->assertSessionHasErrors('character_style');

        $this->assertSame('neutral', $student->fresh()->character_style);
    }

    private function student(): UserRegister
    {
        return UserRegister::create([
            'name' => 'Test Student',
            'email' => 'student@example.test',
            'password' => Hash::make('current-password'),
            'role' => 'student',
        ]);
    }
}
