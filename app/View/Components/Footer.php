<?php

namespace App\View\Components;

use App\Models\Setting;
use App\Support\Branding;
use Carbon\Carbon;
use Illuminate\View\Component;
use Illuminate\View\View;
use Throwable;

class Footer extends Component
{
    public bool $showOfficialLogo;

    public ?string $logoUrl;

    public string $officialLogoClause;

    public ?string $headOfficeAddress;

    public ?string $websiteUrl;

    public ?string $websiteHost;

    public ?string $callCenter;

    public ?string $smsWhatsapp;

    public ?string $sourceUrl;

    public ?string $sourceHost;

    public ?string $formattedFetchedAt;

    /** @var list<array{label: string, url: string}> */
    public array $footerLinks;

    public function __construct()
    {
        $branding = Branding::resolve();

        $this->showOfficialLogo = $branding['show_official_logo'];
        $this->logoUrl = $branding['logo_url'];
        $this->officialLogoClause = $branding['official_logo_clause'];

        try {
            $channels = Setting::getFooterOfficialChannels();
        } catch (Throwable) {
            $channels = [];
        }

        $headOffice = $channels['official_head_office_address'] ?? ['value' => null, 'source_url' => null, 'fetched_at' => null];
        $website = $channels['official_website_url'] ?? ['value' => null, 'source_url' => null, 'fetched_at' => null];
        $callCenter = $channels['official_call_center'] ?? ['value' => null, 'source_url' => null, 'fetched_at' => null];
        $smsWhatsapp = $channels['official_sms_whatsapp'] ?? ['value' => null, 'source_url' => null, 'fetched_at' => null];

        $this->headOfficeAddress = $headOffice['value'];
        $this->websiteUrl = $this->sanitizeExternalUrl($website['value']);
        $this->websiteHost = $this->extractHost($this->websiteUrl);
        $this->callCenter = $callCenter['value'];
        $this->smsWhatsapp = $smsWhatsapp['value'];

        $rawSourceUrl = $headOffice['source_url']
            ?? $website['source_url']
            ?? $callCenter['source_url']
            ?? $smsWhatsapp['source_url'];

        $rawFetchedAt = $headOffice['fetched_at']
            ?? $website['fetched_at']
            ?? $callCenter['fetched_at']
            ?? $smsWhatsapp['fetched_at'];

        $this->sourceUrl = $this->sanitizeExternalUrl($rawSourceUrl);
        $this->sourceHost = $this->extractHost($this->sourceUrl);
        $this->formattedFetchedAt = $this->formatDateInJakarta($rawFetchedAt);

        $this->footerLinks = [
            ['label' => 'Kebijakan Privasi', 'url' => route('public.privacy')],
            ['label' => 'Dasar Hukum', 'url' => route('public.regulations')],
            ['label' => 'Penafian Penelitian', 'url' => route('public.disclaimer')],
            ['label' => 'Tanya Jawab (FAQ)', 'url' => route('public.faq')],
            ['label' => 'Kanal Resmi Jasa Raharja', 'url' => route('public.channels')],
        ];
    }

    public function render(): View
    {
        return view('components.footer');
    }

    protected function sanitizeExternalUrl(?string $url): ?string
    {
        if ($url === null || $url === '') {
            return null;
        }

        $scheme = parse_url($url, PHP_URL_SCHEME);
        if (! is_string($scheme) || ! in_array(strtolower($scheme), ['http', 'https'], true)) {
            return null;
        }

        return $url;
    }

    protected function extractHost(?string $url): ?string
    {
        if ($url === null) {
            return null;
        }

        $host = parse_url($url, PHP_URL_HOST);

        return is_string($host) && $host !== '' ? $host : $url;
    }

    protected function formatDateInJakarta(?string $rawDate): ?string
    {
        if ($rawDate === null || $rawDate === '') {
            return null;
        }

        try {
            $date = preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawDate) === 1
                ? Carbon::createFromFormat('Y-m-d', $rawDate, 'Asia/Jakarta')
                : Carbon::parse($rawDate)->timezone('Asia/Jakarta');

            if ($date === null) {
                return null;
            }

            return $date->locale('id')->translatedFormat('j F Y');
        } catch (Throwable) {
            return null;
        }
    }
}
