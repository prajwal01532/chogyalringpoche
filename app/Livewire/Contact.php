<?php

namespace App\Livewire;

use Livewire\Component;

class Contact extends Component
{
    public function render()
    {
        $settings = \App\Models\SiteContent::getAllSettings();

        return view('livewire.contact', compact('settings'))
            ->layout('components.layouts.app', [
                'title' => 'Contact & Global Bases - Chogyal Rinpoche',
                'description' => 'Get in touch with the team and discover our global bases in Kathmandu, Zurich, and Kalimpong. Send a message to our support hubs.',
            ]);
    }
}
