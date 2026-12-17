<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** A website user's own profile picture. */
class StudentAvatarTest extends TestCase
{
    use RefreshDatabase;

    private function student(): Student
    {
        return Student::create(['email' => 'pema@example.com', 'name' => 'Pema']);
    }

    public function test_user_uploads_a_picture_that_is_stored_square_and_shown(): void
    {
        Storage::fake('public');
        $student = $this->student();

        $this->actingAs($student, 'student')
            ->post(route('student.avatar.update'), ['avatar' => UploadedFile::fake()->image('me.png', 1200, 800)])
            ->assertRedirect(route('student.courses') . '#account')
            ->assertSessionHasNoErrors();

        $path = $student->fresh()->avatar_path;
        $this->assertMatchesRegularExpression('~^avatars/' . $student->id . '-[A-Za-z0-9]{16}\.jpg$~', $path);
        Storage::disk('public')->assertExists($path);

        [$w, $h, $type] = getimagesizefromstring(Storage::disk('public')->get($path));
        $this->assertSame([256, 256, IMAGETYPE_JPEG], [$w, $h, $type]);

        // Shown on the dashboard and in the top menu
        $this->get('/my-courses')->assertOk()->assertSee('/storage/' . $path)->assertSee('Change photo');
    }

    public function test_a_new_picture_replaces_the_old_file_and_remove_deletes_it(): void
    {
        Storage::fake('public');
        $student = $this->student();
        $this->actingAs($student, 'student');

        $this->post(route('student.avatar.update'), ['avatar' => UploadedFile::fake()->image('a.jpg', 300, 300)]);
        $first = $student->fresh()->avatar_path;
        $this->post(route('student.avatar.update'), ['avatar' => UploadedFile::fake()->image('b.jpg', 300, 300)]);
        $second = $student->fresh()->avatar_path;

        $this->assertNotSame($first, $second);
        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists($second);

        $this->post(route('student.avatar.remove'))->assertRedirect();
        $this->assertNull($student->fresh()->avatar_path);
        Storage::disk('public')->assertMissing($second);
        $this->get('/my-courses')->assertSee('Upload photo');
    }

    public function test_non_images_and_huge_files_are_refused(): void
    {
        Storage::fake('public');
        $student = $this->student();
        $this->actingAs($student, 'student');

        $this->post(route('student.avatar.update'), ['avatar' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf')])
            ->assertSessionHasErrors('avatar');
        $this->post(route('student.avatar.update'), ['avatar' => UploadedFile::fake()->image('big.jpg', 400, 400)->size(9000)])
            ->assertSessionHasErrors('avatar');
        $this->post(route('student.avatar.update'), [])->assertSessionHasErrors('avatar');

        $this->assertNull($student->fresh()->avatar_path);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_guests_cannot_upload(): void
    {
        $this->post(route('student.avatar.update'), ['avatar' => UploadedFile::fake()->image('me.jpg')])
            ->assertRedirect(route('student.sign-in'));
    }

    /** The real disk: the file is written under storage/app/public and the site serves it at /storage/... */
    public function test_saved_picture_is_served_publicly(): void
    {
        $student = $this->student();
        $this->actingAs($student, 'student')
            ->post(route('student.avatar.update'), ['avatar' => UploadedFile::fake()->image('me.jpg', 400, 400)]);

        $path = $student->fresh()->avatar_path;
        try {
            $this->assertFileExists(storage_path('app/public/' . $path));
            $this->get('/storage/' . $path)->assertOk()->assertHeader('Content-Type', 'image/jpeg');
        } finally {
            Storage::disk('public')->delete($path);
        }
    }

    public function test_admin_chats_show_the_users_picture(): void
    {
        Storage::fake('public');
        $student = $this->student();
        $student->forceFill(['avatar_path' => 'avatars/1-abc.jpg'])->save();
        $student->chatMessages()->create(['body' => 'Hello']);

        $this->actingAs(\App\Models\User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'x']));
        $this->get(\App\Filament\Pages\Chats::getUrl())->assertOk()->assertSee('/storage/avatars/1-abc.jpg');
    }
}
