<?php

namespace App\Livewire;

use App\Models\Course;
use App\Services\Dodo\DodoPayments;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Courses extends Component
{
    public string $activeCategory = 'all';
    public string $search = '';

    public function setCategory(string $category): void
    {
        $this->activeCategory = $category;
    }

    public function render()
    {
        $query = Course::active();

        if ($this->activeCategory !== 'all') {
            $query->where('category', $this->activeCategory);
        }

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('excerpt', 'like', '%' . $this->search . '%')
                  ->orWhere('content', 'like', '%' . $this->search . '%');
            });
        }

        // Open courses first; "coming soon" courses after them, the next one to open first
        $courses = $query->withCount('lessons as lesson_rows')->ordered()->get()
            ->sortBy(fn (Course $c) => $c->isReleased() ? '0' : '1-' . $c->release_date->format('Ymd'))
            ->values();

        // Featured course on top when not filtering; otherwise the first result
        $featured = null;
        if ($this->activeCategory === 'all' && empty($this->search)) {
            $featured = Course::active()->released()->where('is_featured', true)->withCount('lessons as lesson_rows')->ordered()->first();
        }
        if (!$featured) {
            $featured = $courses->first();
        }

        $gridCourses = $featured
            ? $courses->filter(fn ($c) => $c->id !== $featured->id)
            : $courses;

        $categories = Course::active()
            ->select('category')
            ->selectRaw('count(*) as count')
            ->groupBy('category')
            ->get();

        $student = Auth::guard('student')->user();
        $dodoReady = DodoPayments::configured();

        // One button per card: Continue (owned), Enroll Now (straight to Dodo checkout), Coming soon, or View
        $cardState = fn (Course $c) => match (true) {
            (bool) $student?->ownsCourse($c->id) => 'owned',
            !$c->isReleased() => 'soon',
            $dodoReady && DodoPayments::priceInMinorUnits($c) !== null && $c->lesson_rows > 0 => 'buy',
            default => 'view',
        };

        return view('livewire.courses', compact('featured', 'gridCourses', 'categories', 'cardState'))
            ->layout('components.layouts.app', [
                'title' => 'Courses - Chogyal Rinpoche',
                'description' => __('site.courses_page.hero_desc'),
            ]);
    }
}
