<?php

namespace App\Livewire\Components;

use Livewire\Component;

class Navigation extends Component
{
    public $isMobileMenuOpen = false;
    public $navItems = [];

    public function mount()
    {
        $this->navItems = [
            ['label' => __('site.nav.about'), 'url' => '/about'],
            ['label' => __('site.nav.events'), 'url' => '/events'],
            ['label' => __('site.nav.projects'), 'url' => '/project'],
            ['label' => __('site.nav.help_bia'), 'url' => '#', 'children' => [
                ['label' => __('site.nav.donations'), 'url' => '/support-bia/donations'],
                ['label' => __('site.nav.corporate'), 'url' => '/support-bia/corporate'],
            ]],
            ['label' => __('site.nav.media'), 'url' => '/media'],
            ['label' => __('site.nav.blogs'), 'url' => '/blogs'],
            ['label' => __('site.nav.courses'), 'url' => '/courses'],
        ];
    }

    public function toggleMobileMenu()
    {
        $this->isMobileMenuOpen = !$this->isMobileMenuOpen;
    }

    public function closeMobileMenu()
    {
        $this->isMobileMenuOpen = false;
    }

    public function render()
    {
        return view('livewire.components.navigation');
    }
}
