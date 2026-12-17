<?php

namespace App\Livewire\Components;

use Illuminate\Support\Facades\App;
use Livewire\Component;

class LanguageSwitcher extends Component
{
    public string $currentLocale = 'en';

    public function mount(): void
    {
        $this->currentLocale = session('locale', config('app.locale', 'en'));
    }

    public function switchLocale(string $locale): void
    {
        if (!in_array($locale, ['en', 'zh'])) {
            return;
        }

        session(['locale' => $locale]);
        App::setLocale($locale);
        $this->currentLocale = $locale;

        // Full page reload to re-render all server-side Blade translations
        $this->js('window.location.reload()');
    }

    public function render()
    {
        return view('livewire.components.language-switcher');
    }
}
