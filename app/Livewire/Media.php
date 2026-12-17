<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\WisdomItem;

class Media extends Component
{
    public function render()
    {
        $mediaItems = WisdomItem::orderBy('published_at', 'desc')->get();

        $settings = \App\Models\SiteContent::getAllSettings();

        return view('livewire.media', compact('mediaItems', 'settings'))
            ->layout('components.layouts.app', [
                'title' => 'Media, Videos & Albums - Chogyal Rinpoche',
                'description' => 'Watch filmed retreats, listen to sacred chants albums, and access audio-visual teachings by Chogyal Rinpoche online.',
            ]);
    }
}
