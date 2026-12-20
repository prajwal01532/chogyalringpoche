<?php

namespace App\Livewire;

use App\Models\Course;
use App\Services\Dodo\DodoPayments;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CourseDetail extends Component
{
    public Course $course;

    /** The lesson shown in the player (null = intro video / cover). */
    public ?int $activeLessonId = null;

    /** Set when a visitor clicks a subscriber-only lesson. */
    public ?int $lockedLessonId = null;

    public function mount(string $slug): void
    {
        $this->course = Course::active()->where('slug', $slug)->firstOrFail();

        // Start on the first free lesson when the course has no intro video
        if (!$this->course->youtube_id) {
            $this->activeLessonId = $this->course->lessons()->where('is_free', true)->value('id');
        }
    }

    public function playLesson(int $lessonId): void
    {
        $lesson = $this->course->lessons()->whereKey($lessonId)->first();

        if (!$lesson) {
            return;
        }

        if ($lesson->isUnlockedFor(auth()->user(), Auth::guard('student')->user())) {
            $this->activeLessonId = $lesson->id;
            $this->lockedLessonId = null;
        } else {
            $this->lockedLessonId = $lesson->id;
        }
    }

    /** A buyer marks the lesson in the player as complete (or not), for their dashboard progress. */
    public function toggleComplete(int $lessonId): void
    {
        $student = Auth::guard('student')->user();
        $lesson = $this->course->lessons()->whereKey($lessonId)->first();

        if (!$student || !$lesson || !$student->ownsCourse($this->course->id)) {
            return;
        }

        $done = $student->lessonCompletions()->where('course_lesson_id', $lesson->id);
        if ($done->exists()) {
            $done->delete();
            return;
        }

        $student->lessonCompletions()->create(['course_lesson_id' => $lesson->id]);

        // Move on to the next lesson
        $next = $this->course->lessons()->get()->skipUntil(fn ($l) => $l->id === $lesson->id)->skip(1)->first();
        if ($next) {
            $this->activeLessonId = $next->id;
            $this->lockedLessonId = null;
        }
    }

    public function render()
    {
        $related = Course::active()
            ->where('id', '!=', $this->course->id)
            ->where('category', $this->course->category)
            ->ordered()
            ->take(3)
            ->get();

        if ($related->count() < 3) {
            $more = Course::active()
                ->where('id', '!=', $this->course->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->ordered()
                ->take(3 - $related->count())
                ->get();
            $related = $related->concat($more);
        }

        $student = Auth::guard('student')->user();
        // Admin preview (everything unlocked) only when no user is signed in: a user sees only what they bought
        $user = $student ? null : auth()->user();
        $lessons = $this->course->lessons()->get();

        // Only an unlocked lesson ever reaches the page: locked video links are never sent to the browser
        $activeLesson = $lessons->firstWhere('id', $this->activeLessonId);
        if ($activeLesson && !$activeLesson->isUnlockedFor($user, $student)) {
            $activeLesson = null;
        }

        return view('livewire.course-detail', [
            'relatedCourses' => $related,
            'lessons' => $lessons,
            'activeLesson' => $activeLesson,
            'lockedLesson' => $lessons->firstWhere('id', $this->lockedLessonId),
            'viewer' => $user,
            'student' => $student,
            'ownsCourse' => $ownsCourse = ($student?->ownsCourse($this->course->id) ?? false),
            // Sold here when Dodo is set up, the course has a price, is released and has lessons;
            // otherwise the old enrolment link is used
            'canBuy' => DodoPayments::canSell($this->course),
            'isReleased' => $this->course->isReleased(),
            // Progress for a buyer, and their last purchase if access has ended (to offer buying again)
            'progress' => $ownsCourse ? (clone $this->course)->setRelation('lessons', $lessons)->progressFor($student) : null,
            'endedPurchase' => !$ownsCourse && $student
                ? $student->purchases()->where('course_id', $this->course->id)->latest('paid_at')->first()
                : null,
            // The PDF workbook: buyers and admins can download it
            'canDownloadWorkbook' => $this->course->hasWorkbook() && ($user !== null || $ownsCourse),
            // Everyone else sees the workbook locked (the download route refuses them too)
            'workbookLocked' => $this->course->hasWorkbook() && $user === null && !$ownsCourse,
        ])
            ->layout('components.layouts.app', [
                'title' => $this->course->title,
                'description' => $this->course->excerpt ?? $this->course->title,
            ]);
    }
}
