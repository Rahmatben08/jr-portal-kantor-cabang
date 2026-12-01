<?php

namespace App\View\Components;

use App\Models\Setting;
use App\Support\Branding;
use Illuminate\View\Component;
use Illuminate\View\View;
use Throwable;

class Header extends Component
{
    public bool $showOfficialLogo;

    public ?string $logoUrl;

    public string $portalName;

    public string $subtitle;

    public bool $isHomeActive;

    public ?string $callCenter;

    /** @var list<array{label: string, url: string, active: bool}> */
    public array $navItems;

    public function __construct()
    {
        $branding = Branding::resolve();

        $this->showOfficialLogo = $branding['show_official_logo'];
        $this->logoUrl = $branding['logo_url'];
        $this->portalName = $branding['portal_name'];
        $this->subtitle = $branding['subtitle'];
        $this->isHomeActive = request()->routeIs('public.home');

        try {
            $channels = Setting::getFooterOfficialChannels();
            $this->callCenter = $channels['official_call_center']['value'] ?? null;
        } catch (Throwable) {
            $this->callCenter = null;
        }

        $this->navItems = [
            [
                'label' => 'Kantor Cabang',
                'url' => route('public.offices'),
                'active' => request()->is('kantor*'),
            ],
            [
                'label' => 'Panduan Santunan',
                'url' => route('public.guide'),
                'active' => request()->is('panduan-santunan*'),
            ],
            [
                'label' => 'Layanan Konsultasi',
                'url' => route('public.consultation.form'),
                'active' => request()->is('konsultasi') || request()->is('konsultasi/konfirmasi'),
            ],
            [
                'label' => 'Dasar Hukum',
                'url' => route('public.regulations'),
                'active' => request()->is('dasar-hukum*'),
            ],
            [
                'label' => 'FAQ',
                'url' => route('public.faq'),
                'active' => request()->is('faq*'),
            ],
            [
                'label' => 'Lacak Tiket',
                'url' => route('public.consultation.track'),
                'active' => request()->is('konsultasi/lacak*'),
            ],
        ];
    }

    public function render(): View
    {
        return view('components.header');
    }
}
