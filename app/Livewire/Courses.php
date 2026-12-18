<?php

namespace App\Livewire;

use App\Models\Course;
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

        // Featured courses lead the grid
        $courses = $courses->sortBy(fn (Course $c) => $c->is_featured && $c->isReleased() ? 0 : 1)->values();

        $categories = Course::active()
            ->select('category')
            ->selectRaw('count(*) as count')
            ->groupBy('category')
            ->get();

        $student = Auth::guard('student')->user();

        // Cards only link inside: Continue (owned) or View Course. Enroll Now lives on the course page.
        $cardState = fn (Course $c) => $student?->ownsCourse($c->id) ? 'owned' : 'view';

        return view('livewire.courses', compact('courses', 'categories', 'cardState'))
            ->layout('components.layouts.app', [
                'title' => 'Courses - Chogyal Rinpoche',
                'description' => __('site.courses_page.hero_desc'),
            ]);
    }
}
