<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
use App\Filament\Widgets\LatestMessagesWidget;
use App\Filament\Widgets\MessagesChartWidget;
use App\Filament\Widgets\WelcomeHeroWidget;
use App\Filament\Widgets\SiteStatsWidget;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use App\Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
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
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->renderHook(PanelsRenderHook::SIMPLE_LAYOUT_START, fn () => view('filament.login-hero'), scopes: Login::class)
            ->brandName('AI Brain Technologies')
            ->favicon(asset('favicon.svg'))
            ->brandLogo(fn () => view('filament.brand'))
            ->brandLogoHeight('2.6rem')
            ->topbar(false)
            ->sidebarCollapsibleOnDesktop()
            ->globalSearchKeyBindings(['ctrl+k', 'command+k'])
            ->globalSearchDebounce('300ms')
            ->maxContentWidth('full')
            ->font('Poppins')
            ->navigationGroups(['Content', 'Inbox', 'Site'])
            ->renderHook(PanelsRenderHook::CONTENT_START, fn () => view('filament.navbar'))
            ->renderHook(PanelsRenderHook::STYLES_AFTER, fn () => view('filament.admin-theme'))
            ->colors([
                'primary' => Color::hex('#7367F0'),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                WelcomeHeroWidget::class,
            MessagesChartWidget::class,
            SiteStatsWidget::class,
                LatestMessagesWidget::class,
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
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
