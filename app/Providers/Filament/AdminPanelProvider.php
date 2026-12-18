<?php
 
namespace App\Providers\Filament;
 
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;
 
class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('Chogyal Rinpoche')
            ->sidebarCollapsibleOnDesktop()
            ->login()
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            // Sound + pop-up + notifications when a user writes in the chat (any admin page)
            ->renderHook(PanelsRenderHook::BODY_END, fn () => auth()->check() ? view('filament.chat-alerts') : '')
            ->renderHook(PanelsRenderHook::HEAD_START, fn () => new \Illuminate\Support\HtmlString(\App\Support\BrowserTimezone::SCRIPT))
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn () => Blade::render('
                    <style>
                        @media (min-width: 640px) {
                            .fi-ta-header-ctn {
                                display: flex !important;
                                flex-direction: row !important;
                                justify-content: space-between !important;
                                align-items: center !important;
                                flex-wrap: nowrap !important;
                                gap: 1.5rem !important;
                            }
                            .fi-ta-header {
                                margin-bottom: 0 !important;
                                padding-bottom: 0 !important;
                                border-bottom: none !important;
                                flex-shrink: 0 !important;
                            }
                            .fi-ta-header-toolbar {
                                margin-top: 0 !important;
                                border-top: none !important;
                                background: transparent !important;
                                padding: 0 !important;
                                display: flex !important;
                                justify-content: flex-end !important;
                                align-items: center !important;
                                flex-grow: 1 !important;
                            }
                            .fi-ta-header-toolbar > div {
                                width: auto !important;
                            }
                        }
                    </style>
                ')
            )
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}

