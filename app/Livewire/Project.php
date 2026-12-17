<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Project as ProjectModel;

class Project extends Component
{
    public function render()
    {
        $projects = ProjectModel::all()->keyBy('slug');

        $settings = \App\Models\SiteContent::getAllSettings();

        return view('livewire.project', compact('projects', 'settings'))
            ->layout('components.layouts.app', [
                'title' => 'BIA Projects & Initiatives - Chogyal Rinpoche',
                'description' => 'Discover BIA Foundation’s initiatives including the BIA Institute, Sertshang Home, Bodhisattva School, and Rural Education Support program.',
            ]);
    }
}
