<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * The course's PDF workbook (practice guide, contemplation guide, tracker…), for buyers only.
 * The file sits on the private disk; it is never reachable through /storage.
 */
class CourseWorkbookController extends Controller
{
    /**
     * GET /courses/{slug}/workbook
     * Allowed for: a signed-in site admin, a signed-in student who owns the course, or anyone holding the
     * signed link from the purchase email (it names the student, who must still own the course).
     */
    public function download(Request $request, string $slug): StreamedResponse|RedirectResponse
    {
        $admin = Auth::guard('web')->user(); // site admins only, never a student
        $course = ($admin ? Course::query() : Course::active())->where('slug', $slug)->firstOrFail();

        if (!$course->hasWorkbook()) {
            abort(404);
        }

        $student = Auth::guard('student')->user();
        if (!$student && $request->hasValidSignature() && $request->query('student')) {
            $student = Student::find((int) $request->query('student'));
        }

        // A signed-in user gets only the courses they bought, even with an admin signed in in the same browser
        $allowed = $student !== null ? $student->ownsCourse($course->id) : $admin !== null;

        if (!$allowed) {
            // A guest is probably a buyer on a new device: ask them to sign in, then come back to the course.
            return Auth::guard('student')->check()
                ? abort(403)
                : redirect()->route('student.sign-in', ['course' => $course->slug]);
        }

        return Storage::disk('local')->download($course->workbook_path, $course->workbook_download_name, [
            'Content-Type' => 'application/pdf',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    /** Download link that works without signing in, for the purchase email (valid 7 days). */
    public static function signedUrlFor(Course $course, Student $student): string
    {
        return URL::temporarySignedRoute('courses.workbook', now()->addDays(7), [
            'slug' => $course->slug,
            'student' => $student->id,
        ]);
    }

    /** GET /c/{keyword} — short link for bios and "comment TUMMO" DMs. Unknown keywords go to the catalogue. */
    public function short(string $keyword): RedirectResponse
    {
        $course = Course::active()
            ->where('social_keyword', strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $keyword)))
            ->first();

        return $course
            ? redirect()->route('courses.detail', $course->slug)
            : redirect()->route('courses.index');
    }
}
