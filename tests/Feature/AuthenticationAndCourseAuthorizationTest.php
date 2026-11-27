<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationAndCourseAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_default_user_and_ignores_submitted_role(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'New Student',
            'email' => 'new@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'new@example.com',
            'role' => 'user',
        ]);

        $user = User::where('email', 'new@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('Password123!', $user->password));
    }

    public function test_registration_validates_invalid_and_duplicate_accounts(): void
    {
        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => '',
                'email' => 'not-an-email',
                'password' => 'short',
                'password_confirmation' => 'different',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['name', 'email', 'password']);

        $this->post(route('register.store'), [
            'name' => 'Missing Password',
            'email' => 'missing@example.com',
        ])->assertSessionHasErrors('password');

        User::factory()->create(['email' => 'existing@example.com']);

        $this->post(route('register.store'), [
            'name' => 'Duplicate User',
            'email' => 'existing@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertSessionHasErrors('email');
    }

    public function test_login_authenticates_valid_credentials_and_uses_a_generic_failure(): void
    {
        User::factory()->create([
            'email' => 'member@example.com',
            'password' => 'Password123!',
        ]);

        $this->get(route('login'));
        $sessionIdBeforeLogin = session()->getId();

        $this->post(route('login.attempt'), [
            'email' => 'member@example.com',
            'password' => 'Password123!',
        ])->assertRedirect(route('courses.index'));

        $this->assertAuthenticated();
        $this->assertNotSame($sessionIdBeforeLogin, session()->getId());

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get(route('courses.index'))->assertRedirect(route('login'));
        $this->get(route('students.index'))->assertRedirect(route('login'));

        foreach ([
            ['email' => 'member@example.com', 'password' => 'wrong-password'],
            ['email' => 'unknown@example.com', 'password' => 'Password123!'],
        ] as $credentials) {
            $this->from(route('login'))
                ->post(route('login.attempt'), $credentials)
                ->assertRedirect(route('login'))
                ->assertSessionHasErrors([
                    'email' => 'The provided credentials do not match our records.',
                ]);

            $this->assertSame(
                ['email' => $credentials['email']],
                session('_old_input')
            );
        }
    }

    public function test_guest_is_redirected_to_login_from_protected_lists(): void
    {
        $this->get(route('courses.index'))
            ->assertRedirect(route('login'));

        $this->get(route('students.index'))
            ->assertRedirect(route('login'));
    }

    public function test_users_cannot_manage_another_users_course_and_new_courses_are_owned_by_the_creator(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $course = $this->createCourse($owner, 'Owner Course', 'OWN-101');

        $this->actingAs($otherUser)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertDontSee('Owner Course');

        $this->get(route('courses.show', $course))
            ->assertForbidden();

        $this->get(route('courses.edit', $course))->assertForbidden();
        $this->put(route('courses.update', $course), [
            'name' => 'Changed Course',
            'code' => 'OWN-101',
            'description' => '',
            'credit_hours' => 3,
        ])->assertForbidden();
        $this->delete(route('courses.destroy', $course))->assertForbidden();

        $this->post(route('courses.store'), [
            'name' => 'New Course',
            'code' => 'NEW-101',
            'description' => 'Created by the logged-in user.',
            'credit_hours' => 3,
            'user_id' => $owner->id,
        ])->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'code' => 'NEW-101',
            'user_id' => $otherUser->id,
        ]);

        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee('New Course')
            ->assertDontSee('Owner Course');
    }

    public function test_admin_can_manage_all_courses_and_sees_shared_course_list(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $course = $this->createCourse($owner, 'Owner Course', 'OWN-201');

        $this->actingAs($admin)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Owner Course');

        $this->get(route('courses.show', $course))->assertOk();
        $this->get(route('courses.edit', $course))->assertOk();
        $this->put(route('courses.update', $course), [
            'name' => 'Updated Course',
            'code' => 'OWN-201',
            'description' => 'Updated by an admin.',
            'credit_hours' => 4,
        ])->assertRedirect(route('courses.show', $course));

        $this->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_admin_seeder_creates_the_expected_admin_with_a_hashed_password(): void
    {
        $this->seed(AdminSeeder::class);

        $this->assertDatabaseHas('users', [
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('Admin@123', $admin->password));
    }

    public function test_students_are_shared_between_authenticated_users(): void
    {
        $creator = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($creator)
            ->post(route('students.store'), [
                'name' => 'Shared Student',
                'email' => 'shared.student@example.com',
                'phone' => '555-0100',
                'address' => 'Training Institute',
                'date_of_birth' => '2000-01-01',
            ])
            ->assertRedirect(route('students.index'));

        $student = Student::where('email', 'shared.student@example.com')->firstOrFail();

        $this->actingAs($otherUser)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('Shared Student');

        $this->get(route('students.show', $student))->assertOk();
        $this->get(route('students.edit', $student))->assertOk();
        $this->put(route('students.update', $student), [
            'name' => 'Updated Shared Student',
            'email' => 'shared.student@example.com',
            'phone' => '555-0101',
            'address' => 'Training Institute',
            'date_of_birth' => '2000-01-01',
        ])->assertRedirect(route('students.show', $student));

        $this->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    private function createCourse(User $user, string $name, string $code): Course
    {
        return $user->courses()->create([
            'name' => $name,
            'code' => $code,
            'description' => 'A course description.',
            'credit_hours' => 3,
        ]);
    }
}
