<?php

namespace App\Livewire;

use App\Models\SiteContent;
use Livewire\Component;

class About extends Component
{
    public function render()
    {
        $settings = SiteContent::getAllSettings();

        return view('livewire.about', compact('settings'))
            ->layout('components.layouts.app', [
                'title' => 'About Chogyal Rinpoche - Wisdom & Compassion',
                'description' => 'Learn about Chogyal Rinpoche’s life journey, the East-West legacy, and the humanitarian work of the BIA Foundation and Sertshang Home.',
            ]);
    }
}

