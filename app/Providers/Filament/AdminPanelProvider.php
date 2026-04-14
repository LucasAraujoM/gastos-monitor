<?php

namespace App\Providers\Filament;

use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Hammadzafar05\MobileBottomNav\MobileBottomNav;
use Hammadzafar05\MobileBottomNav\MobileBottomNavItem;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->globalSearch(false)
            ->id('admin')
            ->path('')
            ->defaultThemeMode(ThemeMode::System)
            ->topbar(false)
            ->colors([
                'primary' => Color::Green,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
            ])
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
            ->plugins([
                MobileBottomNav::make()
                    ->items([
                        MobileBottomNavItem::make('Dashboard')
                            ->icon('heroicon-o-home')
                            ->activeIcon('heroicon-s-home')
                            ->url('/'),
                        MobileBottomNavItem::make('Subir Factura')
                            ->icon(Heroicon::Camera)
                            ->url('/camera'),
                    ])
                    ->moreButtonLabel('Mas')
            ])
            ->renderHook(
                \Filament\View\PanelsRenderHook::HEAD_END,
                fn(): string => '
                <style>
                    .fi-header-heading {
                        padding-top: 15px;
                    }
                    /* Adaptación para la barra de estado superior en móviles */
                    .fi-sidebar, .fi-sidebar-nav {
                        padding-top: env(safe-area-inset-top, 40px) !important;
                    }
                    .fi-sidebar-nav{
                        margin-top: 2rem;
                    }
                    /* Opciones del sidebar más grandes para pantallas táctiles */
                    .fi-sidebar-item-button {
                        padding-top: 1rem !important;
                        padding-bottom: 1rem !important;
                        margin-bottom: 0.25rem;
                    }
                    .fi-sidebar-item-label {
                        font-size: 1.1rem !important;
                        font-weight: 500 !important;
                    }
                    .fi-sidebar-item-icon {
                        width: 1.75rem !important;
                        height: 1.75rem !important;
                    }
                    @media (max-width: 1024px) {
                        .fi-topbar,
                        .fi-layout-sidebar-toggle-btn-ctn { 
                            display: none !important; 
                        }
                        .fi-main {
                            padding-top: 0 !important;
                        }
                        .fi-sidebar-header {
                            margin-top: 2rem !important;      
                        }
                    }
                </style>'
            );
    }
}
