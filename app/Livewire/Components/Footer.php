<?php

namespace App\Livewire\Components;

use App\Models\SiteContent;
use Livewire\Component;

class Footer extends Component
{
    public function render()
    {
        $settings = SiteContent::getAllSettings();

        return view('livewire.components.footer', compact('settings'));
    }
}
