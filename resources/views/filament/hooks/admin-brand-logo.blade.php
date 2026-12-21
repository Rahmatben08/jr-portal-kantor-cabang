@php
    use App\Support\Branding;

    $branding = Branding::resolve();
    $showOfficialLogo = $branding['show_official_logo'];
    $logoUrl = $branding['logo_url'];
    $darkBgLogoUrl = $branding['dark_bg_logo_url'];
@endphp

@if ($darkBgLogoUrl)
    <img
        src="{{ $darkBgLogoUrl }}"
        alt="Logo objek penelitian"
        style="height: 34px; width: auto;"
        class="object-contain shrink-0"
    >
@elseif ($showOfficialLogo && $logoUrl)
    <span
        data-branding-logo-container="admin"
        style="background-color: #FFFFFF; padding: 4px 6px; border-radius: 8px;"
        class="inline-flex items-center justify-center shrink-0"
    >
        <img
            src="{{ $logoUrl }}"
            alt="Logo objek penelitian"
            style="height: 34px; width: auto;"
            class="object-contain"
        >
    </span>
@else
    <span
        data-branding-placeholder="admin-topbar"
        class="inline-flex items-center gap-2 shrink-0"
    >
        <span
            aria-hidden="true"
            style="background-color: #FFFFFF; color: #0B4F8A; width: 34px; height: 34px; border-radius: 8px;"
            class="inline-flex items-center justify-center font-bold text-[13px] leading-none shrink-0"
        >
            JR
        </span>
        <span class="font-bold text-[14px] text-white whitespace-nowrap">
            Portal Kantor Cabang
        </span>
    </span>
@endif
