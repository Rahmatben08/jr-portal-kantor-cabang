@props([
    'livewire' => null,
])

@php
    use App\Support\Branding;

    $branding = Branding::resolve();
    $showOfficialLogo = $branding['show_official_logo'];
    $logoUrl = $branding['logo_url'];
    $darkBgLogoUrl = $branding['dark_bg_logo_url'];
    $isChallengingMfa = is_object($livewire) && method_exists($livewire, 'isChallengingMultiFactor')
        ? (bool) $livewire->isChallengingMultiFactor()
        : false;
@endphp

@push('styles')
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @vite(['resources/css/app.css'])
    <style>
        .jr-admin-auth-shell {
            font-family: 'Public Sans', ui-sans-serif, system-ui, sans-serif;
        }

        /* Kartu Login (Figma 69:2) */
        .jr-admin-login-card .fi-fo-field-label:not(.fi-fo-checkbox-label) .fi-fo-field-label-content {
            font-size: 14px;
            font-weight: 600;
            color: #0F172A;
        }

        .jr-admin-login-card .fi-fo-checkbox-label,
        .jr-admin-login-card .fi-fo-checkbox-label span {
            font-size: 14px;
            font-weight: 400;
            color: #475569;
        }

        .jr-admin-login-card .fi-input-wrp {
            min-height: 44px;
            border-radius: 8px;
            border: 1.5px solid #64748B;
            background-color: #FFFFFF;
            box-shadow: none;
        }

        .jr-admin-login-card .fi-input-wrp:focus-within {
            border-color: #0B4F8A;
            box-shadow: 0 0 0 3px rgba(11, 79, 138, 0.14);
        }

        .jr-admin-login-card .fi-input {
            font-size: 15px;
            color: #0F172A;
            padding-top: 0.625rem;
            padding-bottom: 0.625rem;
        }

        .jr-admin-login-card .fi-fo-checkbox-label {
            font-size: 14px;
            font-weight: 400;
            color: #475569;
        }

        .jr-admin-login-card .fi-checkbox-input:checked {
            background-color: #0B4F8A;
            border-color: #0B4F8A;
        }

        .jr-admin-login-card .fi-ac-btn-action[type="submit"],
        .jr-admin-login-card button[type="submit"] {
            height: 48px;
            border-radius: 8px;
            background-color: #0B4F8A;
            font-size: 15px;
            font-weight: 700;
            color: #FFFFFF;
            box-shadow: none;
        }

        .jr-admin-login-card .fi-ac-btn-action[type="submit"]:hover,
        .jr-admin-login-card button[type="submit"]:hover {
            background-color: #083B66;
        }

        /* Kartu Tantangan 2FA (Figma 142:9) */
        .jr-admin-mfa-card #multiFactorChallengeForm {
            display: flex;
            flex-direction: column;
            gap: 16px;
            width: 100%;
        }

        .jr-admin-mfa-card .fi-fo-one-time-code-input .fi-fo-field-label-ctn,
        .jr-admin-mfa-card .fi-fo-field:has(.fi-one-time-code-input-ctn) .fi-fo-field-label-ctn {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .jr-admin-mfa-card .fi-fo-field:has(.fi-one-time-code-input-ctn) .fi-link,
        .jr-admin-mfa-card .fi-fo-field:has(.fi-one-time-code-input-ctn) .fi-sc-actions,
        .jr-admin-mfa-card .fi-fo-field:has(.fi-one-time-code-input-ctn) .fi-fo-field-wrp-below-content {
            display: none;
        }

        .jr-admin-mfa-card .fi-one-time-code-input-ctn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .jr-admin-mfa-card .fi-one-time-code-input-digit {
            width: 52px;
            height: 56px;
            border-radius: 8px;
            border: 1px solid #64748B;
            background-color: #FFFFFF;
            font-size: 22px;
            font-weight: 700;
            line-height: 28px;
            color: #0F172A;
            text-align: center;
            box-shadow: none;
        }

        .jr-admin-mfa-card .fi-one-time-code-input-digit:focus {
            background-color: #F8FAFC;
            border-width: 2px;
            border-color: #64748B;
            outline: 2px solid rgba(11, 79, 138, 0.2);
            outline-offset: 1px;
        }

        .jr-admin-mfa-card .fi-sc-actions {
            width: 100%;
        }

        .jr-admin-mfa-card button[type="submit"] {
            height: 48px;
            width: 100%;
            border-radius: 8px;
            background-color: #0B4F8A;
            font-size: 14px;
            font-weight: 700;
            line-height: 20px;
            color: #FFFFFF;
            box-shadow: none;
        }

        .jr-admin-mfa-card button[type="submit"]:hover {
            background-color: #083B66;
        }

        .jr-admin-mfa-card .fi-fo-field-content-col {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .jr-admin-mfa-card .fi-fo-field-wrp-below-content {
            margin-top: 12px;
            text-align: center;
        }

        .jr-admin-mfa-card .fi-fo-field-wrp-below-content .fi-link {
            font-size: 12px;
            font-weight: 500;
            color: #0B4F8A;
        }

        .jr-admin-mfa-card .fi-input-wrp {
            min-height: 44px;
            border-radius: 8px;
            border: 1.5px solid #64748B;
            background-color: #FFFFFF;
            box-shadow: none;
            width: 100%;
        }
    </style>
@endpush

<x-filament-panels::layout.base :livewire="$livewire">
    <div class="jr-admin-auth-shell min-h-screen flex flex-col {{ $isChallengingMfa ? 'bg-[#F1F5F9]' : 'bg-[#F8FAFC]' }}">
        {{-- Header Admin Login (Figma 378:2979 & 378:2995) --}}
        <header class="bg-[#0B4F8A] h-[68px] shrink-0">
            <div class="max-w-[1280px] mx-auto h-full px-5 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    @if ($darkBgLogoUrl)
                        <img
                            src="{{ $darkBgLogoUrl }}"
                            alt="Logo objek penelitian"
                            width="40"
                            height="40"
                            class="h-[40px] w-auto object-contain shrink-0"
                        >
                    @elseif ($showOfficialLogo && $logoUrl)
                        <span
                            data-branding-logo-container="admin-login"
                            style="background-color: #FFFFFF; padding: 4px 6px; border-radius: 8px;"
                            class="inline-flex items-center justify-center shrink-0"
                        >
                            <img
                                src="{{ $logoUrl }}"
                                alt="Logo objek penelitian"
                                style="height: 40px; width: auto;"
                                class="object-contain"
                            >
                        </span>
                    @else
                        <span
                            data-branding-placeholder="admin-login-header"
                            aria-hidden="true"
                            style="background-color: #FFFFFF; color: #0B4F8A;"
                            class="w-[40px] h-[40px] rounded-[8px] font-bold text-[14px] inline-flex items-center justify-center shrink-0"
                        >
                            JR
                        </span>
                    @endif

                    <div class="flex flex-col gap-0.5 leading-normal min-w-0">
                        <span class="font-bold text-[15px] text-white truncate">
                            Portal Kantor Cabang — Panel Petugas
                        </span>
                        <span class="font-normal text-[12px] text-[#CBD5E1] truncate">
                            PT Jasa Raharja (Persero) Cabang Palembang
                        </span>
                    </div>
                </div>

                <a
                    href="{{ route('public.home') }}"
                    class="inline-flex items-center justify-center h-[44px] px-[15px] rounded-[8px] bg-white/10 hover:bg-white/20 border border-white text-[13px] font-medium text-white whitespace-nowrap transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white shrink-0"
                >
                    ← Kembali ke Portal Publik
                </a>
            </div>
        </header>

        {{-- Area Konten Utama --}}
        <main id="fi-main-content" tabindex="-1" class="flex-1 flex flex-col">
            {{ $slot }}
        </main>

        {{-- Footer Portal (Figma 228:1241 & 228:1299 — Memakai Komponen Footer Resmi Tanpa Hardcode & Tanpa NIM) --}}
        <x-footer />
    </div>
</x-filament-panels::layout.base>
