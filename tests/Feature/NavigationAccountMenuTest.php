<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The round account icon at the end of the top menu, with its hover menu. */
class NavigationAccountMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_log_in_and_sign_up(): void
    {
        $this->get('/courses')->assertOk()
            ->assertSee('Log in')->assertSee('Sign up')
            ->assertDontSee('View profile')->assertDontSee('Log out');
    }

    public function test_signed_in_user_sees_view_profile_and_log_out(): void
    {
        $student = Student::create(['email' => 'nav@example.com']);

        $this->actingAs($student, 'student')->get('/courses')->assertOk()
            ->assertSee('View profile')->assertSee('Log out')
            ->assertSee('nav@example.com')
            ->assertSee(route('student.sign-out'))
            ->assertDontSee('Sign up');
    }
}
