<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\BlogPost;

class Blog extends Component
{
    public string $activeCategory = 'all';
    public string $search = '';

    public function setCategory(string $category): void
    {
        $this->activeCategory = $category;
    }

    public function render()
    {
        $query = BlogPost::where('is_active', true);

        if ($this->activeCategory !== 'all') {
            $query->where('category', $this->activeCategory);
        }

        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('excerpt', 'like', '%' . $this->search . '%')
                  ->orWhere('content', 'like', '%' . $this->search . '%');
            });
        }

        $posts = $query->orderBy('published_at', 'desc')->get();

        // Get the featured post if no search / filter, or just first post of results
        $featured = null;
        if ($this->activeCategory === 'all' && empty($this->search)) {
            $featured = BlogPost::where('is_active', true)->where('is_featured', true)->first();
        }
        if (!$featured) {
            $featured = $posts->first();
        }

        // Exclude featured post from the grid list so it doesn't repeat
        $gridPosts = $posts;
        if ($featured) {
            $gridPosts = $posts->filter(fn($p) => $p->id !== $featured->id);
        }

        // Get unique categories with post counts for the sidebar/filter
        $categories = BlogPost::where('is_active', true)
            ->select('category')
            ->selectRaw('count(*) as count')
            ->groupBy('category')
            ->get();

        return view('livewire.blog', compact('featured', 'gridPosts', 'categories'))
            ->layout('components.layouts.app', [
                'title' => 'Spiritual Blogs & Articles - Chogyal Rinpoche',
                'description' => 'Read inspiring blogs, essays, and spiritual articles on Buddhist philosophy, mind training, and active compassion by Chogyal Rinpoche.',
            ]);
    }
}
