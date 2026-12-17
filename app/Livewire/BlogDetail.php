<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\BlogPost;

class BlogDetail extends Component
{
    public BlogPost $post;

    public function mount(string $slug): void
    {
        $this->post = BlogPost::where('slug', $slug)->where('is_active', true)->firstOrFail();
    }

    public function render()
    {
        // Get related posts (excluding this one)
        $relatedPosts = BlogPost::where('is_active', true)
            ->where('id', '!=', $this->post->id)
            ->where('category', $this->post->category)
            ->take(3)
            ->get();

        // If not enough in the same category, get recent ones
        if ($relatedPosts->count() < 3) {
            $morePosts = BlogPost::where('is_active', true)
                ->where('id', '!=', $this->post->id)
                ->whereNotIn('id', $relatedPosts->pluck('id'))
                ->take(3 - $relatedPosts->count())
                ->get();
            $relatedPosts = $relatedPosts->concat($morePosts);
        }

        return view('livewire.blog-detail', compact('relatedPosts'))
            ->layout('components.layouts.app', [
                'title' => $this->post->title,
                'description' => $this->post->excerpt ?? $this->post->title,
            ]);
    }
}
