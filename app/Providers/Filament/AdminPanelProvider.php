<?php

namespace App\Providers\Filament;

use App\Filament\AvatarProviders\LocalSvgAvatarProvider;
use App\Filament\Pages\Auth\Login;
use App\Filament\Widgets\StatsOverviewWidget;
use App\Filament\Widgets\TopicChartWidget;
use App\Http\Middleware\EnsureAdminMultiFactorAuthentication;
use App\Support\Branding;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\FontProviders\LocalFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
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
            ->profile()
            ->topNavigation()
            ->multiFactorAuthentication([
                AppAuthentication::make()
                    ->recoverable()
                    ->codeWindow(2),
            ], isRequired: true)
            ->multiFactorAuthenticationRequiredMiddlewareName(EnsureAdminMultiFactorAuthentication::class)
            ->brandName('Portal Kantor Cabang, Panel Petugas')
            ->brandLogo(static function (): ?string {
                $branding = Branding::resolve();

                return $branding['show_official_logo'] ? $branding['logo_url'] : null;
            })
            ->brandLogoHeight('2.5rem')
            ->favicon(static function (): string {
                $branding = Branding::resolve();
                $logoUrl = $branding['show_official_logo'] ? $branding['logo_url'] : null;

                return $logoUrl ?? asset('favicon.svg');
            })
            ->font('Public Sans', provider: LocalFontProvider::class)
            ->defaultAvatarProvider(LocalSvgAvatarProvider::class)
            ->colors([
                'primary' => Color::hex('#0B4F8A'),
                'info' => Color::hex('#3B82F6'),
                'warning' => Color::hex('#D97706'),
                'danger' => Color::hex('#DC2626'),
                'success' => Color::hex('#16A34A'),
            ])
            ->renderHook(
                PanelsRenderHook::STYLES_AFTER,
                fn (): View => view('filament.hooks.admin-theme-styles'),
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                StatsOverviewWidget::class,
                TopicChartWidget::class,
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
