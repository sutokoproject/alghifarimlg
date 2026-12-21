<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
use App\Filament\Pages\Dashboard;
use Filament\Actions\CreateAction;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function boot(): void
    {
        CreateAction::configureUsing(function (CreateAction $action): void {
            $action
                ->createAnother(false)
                ->modalSubmitActionLabel('Simpan')
                ->modalCancelActionLabel('Cancel')
                ->extraModalFooterActions(fn (CreateAction $action): array => []);
        });
    }

    public function panel(Panel $panel): Panel
    {
        $loginLogoUrl = asset('images/logo-putih.png');

        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->globalSearch(false)
            ->login(Login::class)
            ->colors([
                'primary' => Color::Blue,
            ])
            ->brandName('Alghifari')
            ->favicon(asset('images/logo-alghifari-putih.svg'))
            ->brandLogo(fn () => view('filament.brand-logo'))
            ->brandLogoHeight('2.25rem')
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Dashboard')
                    ->icon('heroicon-o-home'),

                NavigationGroup::make()
                    ->label('Landingpage')
                    ->icon('heroicon-o-rectangle-stack'),

                NavigationGroup::make()
                    ->label('Program Donasi')
                    ->icon('heroicon-o-heart'),

                NavigationGroup::make()
                    ->label('Berita')
                    ->icon('heroicon-o-newspaper'),

                NavigationGroup::make()
                    ->label('Kajian & Event')
                    ->icon('heroicon-o-calendar-days'),
            ])
            ->resources([
                // Auto-discovery
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                function () use ($loginLogoUrl): string {
                    $baseCss = <<<'HTML'
                        <style>
                            /* 1. Latar Belakang & Layout Navigasi */
                            .fi-sidebar,
                            .fi-sidebar-header {
                                background-color: #1b365d !important;
                            }

                            .fi-sidebar-nav {
                                padding: 0.95rem !important;
                            }

                            .fi-sidebar-nav-groups {
                                gap: 0.5rem !important;
                                padding: 0.5rem !important;
                            }

                            /* 2. Top-Level Items (Dashboard) & Parent Groups */
                            .fi-sidebar-item {
                                padding-left: 0 !important;
                                margin-left: 0 !important;
                            }

                            .fi-sidebar-item-btn,
                            .fi-sidebar-group-button {
                                padding: 0.625rem 0.875rem !important;
                                border-radius: 0.75rem !important;
                                transition: all 0.2s ease-in-out !important;
                                border: 1px solid transparent !important;
                            }

                            /* Ukuran Font Menu Utama & Group */
                            .fi-sidebar-group-button-label,
                            .fi-sidebar-group-button span,
                            .fi-sidebar-item-label,
                            .fi-sidebar-item-btn span {
                                color: #ffffff !important;
                                font-weight: 600 !important;
                                font-size: 0.95rem !important;
                            }

                            .fi-sidebar-group-label {
                                font-size: 0.85rem !important;
                                line-height: 1.25rem !important;
                                font-weight: 600 !important;
                                color: rgba(255, 255, 255, 0.6) !important;
                            }

                            /* Ukuran Ikon SVG Menu Utama */
                            .fi-sidebar-group-button svg,
                            .fi-sidebar-item-btn svg {
                                color: #ffffff !important;
                                width: 1.25rem !important;
                                height: 1.25rem !important;
                            }

                            /* 3. Submenu Container Standar untuk Group */
                            .fi-sidebar-group-items {
                                position: relative !important;
                                margin: 0.35rem 0 0.35rem 1.15rem !important;
                                padding-left: 0.85rem !important;
                                border-left: 1px solid rgba(255, 255, 255, 0.20) !important;
                            }

                            /* 4. Pembersihan Total Elemen Bawaan Filament Pada Submenu */
                            .fi-sidebar-group-items::before,
                            .fi-sidebar-group-items::after,
                            .fi-sidebar-group-items .fi-sidebar-item::before,
                            .fi-sidebar-group-items .fi-sidebar-item::after,
                            .fi-sidebar-group-items a::before,
                            .fi-sidebar-group-items a::after,
                            .fi-sidebar-group-items button::before,
                            .fi-sidebar-group-items button::after,
                            .fi-sidebar-group-items span.rounded-full,
                            .fi-sidebar-group-items [class*="size-"],
                            .fi-sidebar-group-items .fi-sidebar-item-grouped-border,
                            .fi-sidebar-group-items .fi-sidebar-item-icon,
                            .fi-sidebar-group-items .fi-sidebar-item-icon-ctn {
                                display: none !important;
                                content: none !important;
                                border: none !important;
                                background: none !important;
                            }

                            /* 5. Base Submenu Button Style */
                            .fi-sidebar-group-items .fi-sidebar-item {
                                position: relative !important;
                            }

                            .fi-sidebar-group-items .fi-sidebar-item-btn {
                                width: 100% !important;
                                padding: 0.55rem 0.9rem !important;
                                margin-bottom: 0.15rem !important;
                                border-radius: 0.65rem !important;
                                background: transparent !important;
                                border: 1px solid transparent !important;
                                transition: background-color 0.2s ease, transform 0.2s ease !important;
                            }

                            /* Ukuran Font Submenu */
                            .fi-sidebar-group-items .fi-sidebar-item-label {
                                color: rgba(255, 255, 255, 0.75) !important;
                                font-weight: 500 !important;
                                font-size: 0.85rem !important;
                            }

                            /* 6. Hover State Non-Active Items */
                            .fi-sidebar-group-items .fi-sidebar-item:not(.fi-sidebar-item-active) .fi-sidebar-item-btn:hover,
                            .fi-sidebar-item:not(.fi-sidebar-item-active) > .fi-sidebar-item-btn:hover {
                                background: rgba(59, 130, 246, 0.15) !important;
                                transform: translateX(2px);
                            }

                            .fi-sidebar-group-items .fi-sidebar-item:not(.fi-sidebar-item-active) .fi-sidebar-item-btn:hover .fi-sidebar-item-label,
                            .fi-sidebar-item:not(.fi-sidebar-item-active) > .fi-sidebar-item-btn:hover .fi-sidebar-item-label {
                                color: #ffffff !important;
                            }

                            /* 7. Active State Universal (Dashboard & Submenu) */
                            .fi-sidebar-group-items .fi-sidebar-item-active .fi-sidebar-item-btn,
                            .fi-sidebar-item.fi-active > .fi-sidebar-item-btn,
                            .fi-sidebar-group.fi-active > .fi-sidebar-group-button {
                                background: rgba(37, 99, 235, 0.32) !important;
                                border: 1px solid rgba(96, 165, 250, 0.30) !important;
                                border-radius: 0.65rem !important;
                                box-shadow: inset 3px 0 0 #3b82f6, 0 3px 12px rgba(0, 0, 0, 0.12) !important;
                            }

                            .fi-sidebar-group-items .fi-sidebar-item-active .fi-sidebar-item-label,
                            .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-label,
                            .fi-sidebar-item.fi-active > .fi-sidebar-item-btn svg {
                                color: #ffffff !important;
                                font-weight: 700 !important;
                            }

                            /* Freeze Active Item Hover State */
                            .fi-sidebar-group-items .fi-sidebar-item-active .fi-sidebar-item-btn:hover,
                            .fi-sidebar-item.fi-active > .fi-sidebar-item-btn:hover,
                            .fi-sidebar-item.fi-sidebar-item-active > .fi-sidebar-item-btn:hover {
                                background: rgba(37, 99, 235, 0.32) !important;
                                transform: none !important;
                            }

                            /* 8. Footer Modal: 2 Tombol Fill Container, Simpan di Kanan */
                            .fi-modal-footer-actions {
                                display: flex !important;
                                flex-direction: row !important;
                                align-items: center !important;
                                justify-content: space-between !important;
                                gap: 0.75rem !important;
                                width: 100% !important;
                            }

                            .fi-modal-footer-actions > * {
                                flex: 1 1 0% !important;
                                width: 100% !important;
                                margin: 0 !important;
                            }

                            .fi-modal-footer-actions button[type="submit"] {
                                order: 2 !important;
                                width: 100% !important;
                                justify-content: center !important;
                            }

                            .fi-modal-footer-actions button[type="button"]:not([type="submit"]) {
                                order: 1 !important;
                                width: 100% !important;
                                justify-content: center !important;
                            }

                            /* 9. Mobile: Teks "Simpan Perubahan" 1 Baris & Aksi Tabel Menumpuk + Ikon Agak Besar */
                            @media (max-width: 639px) {
                                .fi-modal-footer-actions {
                                    gap: 0.5rem !important;
                                }

                                .fi-modal-footer-actions button {
                                    white-space: nowrap !important;
                                    font-size: 0.78rem !important;
                                    padding-inline: 0.65rem !important;
                                }

                                .fi-ta-record-actions {
                                    flex-direction: column !important;
                                    align-items: center !important;
                                    justify-content: center !important;
                                    gap: 0.4rem !important;
                                }

                                .fi-ta-record-actions .fi-btn-label,
                                .fi-ta-record-actions a > span:not([class*="sr-only"]),
                                .fi-ta-record-actions button > span:not([class*="sr-only"]),
                                .fi-ta-actions .fi-btn-label,
                                .fi-ta-actions a > span:not([class*="sr-only"]),
                                .fi-ta-actions button > span:not([class*="sr-only"]) {
                                    display: none !important;
                                }

                                .fi-ta-record-actions .fi-btn,
                                .fi-ta-record-actions .fi-link,
                                .fi-ta-actions .fi-btn,
                                .fi-ta-actions .fi-link {
                                    padding: 0.45rem !important;
                                    gap: 0 !important;
                                }

                                .fi-ta-record-actions svg,
                                .fi-ta-actions svg {
                                    width: 1.2rem !important;
                                    height: 1.2rem !important;
                                }

                                .fi-ta-cell:last-child,
                                .fi-ta-header-cell:last-child {
                                    padding-right: 0.75rem !important;
                                }
                            }

                            /* 10. Jarak Horizontal Antar Kolom Tabel di Desktop (Mobile Tetap Ringkas) */
                            @media (min-width: 640px) {
                                .fi-ta-header-cell,
                                .fi-ta-cell {
                                    padding-left: 1.5rem !important;
                                    padding-right: 1.5rem !important;
                                }

                                .fi-ta-header-cell:first-child,
                                .fi-ta-cell:first-child {
                                    padding-left: 1.75rem !important;
                                }

                                .fi-ta-header-cell:last-child,
                                .fi-ta-cell:last-child {
                                    padding-right: 1.75rem !important;
                                }
                            }

                            .program-donasi-upload .filepond--item {
                                margin: 8px !important;
                            }

                            /* 11. Lebar Sidebar Mobile (Aktif di semua halaman /admin) */
                            @media (max-width: 1023px) {
                                #fi-main-sidebar,
                                #fi-main-sidebar.fi-sidebar,
                                #fi-main-sidebar.fi-main-sidebar,
                                #fi-main-sidebar.fi-sidebar-open {
                                    width: 16rem !important;
                                    min-width: 0 !important;
                                    max-width: 75vw !important;
                                    flex-basis: 16rem !important;
                                }

                                #fi-main-sidebar .fi-sidebar-header {
                                    padding-inline: 0.75rem !important;
                                }

                                #fi-main-sidebar .fi-sidebar-nav {
                                    padding: 0.65rem !important;
                                }
                            }
                        </style>
                    HTML;

                    if (! request()->routeIs('filament.admin.auth.login')) {
                        return $baseCss;
                    }

                    $loginCss = <<<HTML
                        <style>
                            .fi-simple-layout {
                                background: #ffffff !important;
                                min-height: 100vh !important;
                                padding: 1.5rem !important;
                            }

                            .fi-simple-main,
                            .fi-simple-panel,
                            .fi-simple-main > section {
                                background: linear-gradient(135deg, #2687BB 0%, #225979 100%) !important;
                                color: #ffffff !important;
                                border-radius: 1.25rem !important;
                                border: 1px solid rgba(255, 255, 255, 0.2) !important;
                                box-shadow: 0 22px 50px rgba(34, 89, 121, 0.28) !important;
                                padding: 2.25rem 2rem !important;
                                max-width: 28rem !important;
                            }

                            .fi-simple-header .fi-logo img {
                                content: url("{$loginLogoUrl}");
                                height: 3.5rem !important;
                                width: auto !important;
                                margin-inline: auto !important;
                            }

                            .fi-simple-main h1,
                            .fi-simple-main h2,
                            .fi-simple-main p,
                            .fi-simple-main label,
                            .fi-simple-main .fi-fo-field-wrp-label,
                            .fi-simple-main .fi-fo-field-wrp-label *,
                            .fi-simple-main .fi-checkbox-label,
                            .fi-simple-main [class*="fi-fo-field-wrp"] label,
                            .fi-simple-main [class*="fi-fo-field-wrp"] label * {
                                color: #ffffff !important;
                            }

                            .fi-simple-main .fi-fo-field-wrp-label-required-mark,
                            .fi-simple-main abbr[title] {
                                color: #fca5a5 !important;
                            }

                            .fi-simple-main input:not([type="checkbox"]),
                            .fi-simple-main .fi-input-wrp,
                            .fi-simple-main .fi-input-wrp input {
                                background-color: #ffffff !important;
                                color: #0f172a !important;
                                border-radius: 0.65rem !important;
                            }

                            .fi-simple-main .fi-btn[type="submit"] {
                                background-color: #ffffff !important;
                                color: #225979 !important;
                                font-weight: 700 !important;
                                border: none !important;
                            }
                        </style>
                    HTML;

                    return $baseCss . $loginCss;
                }
            )
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}