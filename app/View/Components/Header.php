<?php

namespace App\View\Components;

use App\Support\Branding;
use Illuminate\View\Component;
use Illuminate\View\View;

class Header extends Component
{
    public bool $showOfficialLogo;

    public ?string $logoUrl;

    public string $portalName;

    public string $subtitle;

    /** @var list<array{label: string, url: string, active: bool}> */
    public array $navItems;

    public function __construct()
    {
        $branding = Branding::resolve();

        $this->showOfficialLogo = $branding['show_official_logo'];
        $this->logoUrl = $branding['logo_url'];
        $this->portalName = $branding['portal_name'];
        $this->subtitle = $branding['subtitle'];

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
