@vite(['resources/css/app.css'])
<style>
    /* Tema Panel Admin Filament 5 — Acuan Visual Figma (#0B4F8A, #F8FAFC, Public Sans) */
    .fi-panel-admin {
        font-family: 'Public Sans', ui-sans-serif, system-ui, sans-serif;
    }

    .fi-panel-admin .fi-body,
    .fi-panel-admin .fi-layout,
    .fi-panel-admin .fi-main-ctn {
        background-color: #F8FAFC;
    }

    /* Topbar Biru Korporat (#0B4F8A, 68px — Figma 228:1330) */
    .fi-panel-admin .fi-topbar-ctn {
        background-color: #0B4F8A;
        border-bottom: 1px solid #64748B;
    }

    .fi-panel-admin .fi-topbar {
        min-height: 68px;
        background-color: #0B4F8A;
        box-shadow: none;
        --tw-ring-color: transparent;
    }

    .fi-panel-admin .fi-topbar .fi-logo,
    .fi-panel-admin .fi-topbar .fi-logo span,
    .fi-panel-admin .fi-topbar-item-btn,
    .fi-panel-admin .fi-topbar-item-label,
    .fi-panel-admin .fi-topbar-open-sidebar-btn,
    .fi-panel-admin .fi-topbar-close-sidebar-btn {
        color: #FFFFFF !important;
    }

    .fi-panel-admin .fi-topbar .fi-topbar-item-icon {
        color: #CBD5E1 !important;
    }

    .fi-panel-admin .fi-topbar-nav-groups {
        flex-wrap: nowrap;
        gap: 2px;
    }

    .fi-panel-admin .fi-topbar-item-btn {
        min-height: 40px;
        border-radius: 6px;
        padding-left: 10px;
        padding-right: 10px;
        font-size: 13px;
        font-weight: 500;
        white-space: nowrap;
    }

    .fi-panel-admin .fi-topbar-item-btn:hover {
        background-color: rgba(255, 255, 255, 0.12) !important;
    }

    .fi-panel-admin .fi-topbar-item.fi-active > .fi-topbar-item-btn {
        background-color: rgba(255, 255, 255, 0.16) !important;
        font-weight: 700;
    }

    .fi-panel-admin .fi-topbar-item.fi-active .fi-topbar-item-icon {
        color: #FFFFFF !important;
    }

    /* Kontras tombol solid Filament 5 agar selaras warna korporat & WCAG AA */
    .fi-panel-admin .fi-btn.fi-color-primary:not(.fi-outlined):not(.jr-export-csv-btn):not(.jr-inbox-detail-btn) {
        background-color: #0B4F8A !important;
        color: #FFFFFF !important;
    }

    .fi-panel-admin .fi-btn.fi-color-primary:not(.fi-outlined):not(.jr-export-csv-btn):not(.jr-inbox-detail-btn):hover {
        background-color: #083C6A !important;
    }

    .fi-panel-admin .fi-btn.fi-color-danger:not(.fi-outlined) {
        background-color: #B91C1C !important;
        color: #FFFFFF !important;
    }

    .fi-panel-admin .fi-btn.fi-color-danger:not(.fi-outlined):hover {
        background-color: #991B1B !important;
    }

    .fi-panel-admin .fi-btn.fi-color-success:not(.fi-outlined) {
        background-color: #166534 !important;
        color: #FFFFFF !important;
    }

    .fi-panel-admin .fi-btn.fi-color-success:not(.fi-outlined):hover {
        background-color: #14532D !important;
    }

    .fi-panel-admin .fi-btn.fi-color-warning:not(.fi-outlined) {
        background-color: #B45309 !important;
        color: #FFFFFF !important;
    }

    .fi-panel-admin .fi-btn.fi-color-warning:not(.fi-outlined):hover {
        background-color: #92400E !important;
    }

    .fi-panel-admin .fi-btn.fi-color-primary:not(.fi-outlined):not(.jr-export-csv-btn):not(.jr-inbox-detail-btn) svg,
    .fi-panel-admin .fi-btn.fi-color-danger:not(.fi-outlined) svg,
    .fi-panel-admin .fi-btn.fi-color-success:not(.fi-outlined) svg,
    .fi-panel-admin .fi-btn.fi-color-warning:not(.fi-outlined) svg {
        color: #FFFFFF !important;
    }

    /* Header Halaman Kotak Masuk (Figma 69:98–99) */
    .fi-panel-admin .fi-header-heading {
        color: #0B4F8A;
        font-size: 26px;
        font-weight: 700;
        line-height: 1.25;
    }

    .fi-panel-admin .fi-header-subheading {
        color: #475569;
        font-size: 15px;
        line-height: 1.45;
    }

    /* Tombol Ekspor CSV (Figma 69:135) */
    .fi-panel-admin .jr-export-csv-btn {
        background-color: #FFFFFF !important;
        color: #475569 !important;
        border: 1px solid #0B4F8A !important;
        border-left-width: 4px !important;
        border-radius: 6px !important;
        font-weight: 700 !important;
        min-height: 40px;
        box-shadow: none !important;
    }

    .fi-panel-admin .jr-export-csv-btn:hover {
        background-color: #EFF6FF !important;
        color: #0B4F8A !important;
    }

    /* Kontainer Tabel Daftar Tiket (Figma 69:137) */
    .fi-panel-admin .fi-ta-ctn {
        border-radius: 12px;
        border: 1px solid #E2E8F0;
        box-shadow: none;
        background-color: #FFFFFF;
    }

    .fi-panel-admin .fi-ta-header-cell {
        background-color: #F8FAFC;
        color: #475569;
        font-size: 14px;
        font-weight: 700;
    }

    .fi-panel-admin .jr-inbox-detail-btn {
        min-height: 44px;
        border-radius: 6px !important;
        border: 1px solid #64748B !important;
        background-color: #FFFFFF !important;
        color: #0B4F8A !important;
        font-size: 14px !important;
        font-weight: 700 !important;
        padding-left: 14px !important;
        padding-right: 14px !important;
        box-shadow: none !important;
    }

    .fi-panel-admin .jr-inbox-detail-btn:hover {
        background-color: #EFF6FF !important;
    }

    /* Modal Konfirmasi Aksi Tiket (Figma 142:209) */
    .fi-panel-admin .fi-modal-window {
        border-radius: 16px;
        border: 1px solid #E2E8F0;
    }

    .fi-panel-admin .fi-modal-heading {
        font-size: 19px;
        font-weight: 700;
        color: #1E293B;
    }

    .fi-panel-admin .fi-modal-description {
        font-size: 14px;
        line-height: 22px;
        color: #64748B;
    }

    .fi-panel-admin .fi-modal-footer-actions {
        flex-direction: row-reverse;
        justify-content: flex-end;
    }

    /* Kontras Tabel & Tombol Sekunder (Batal / Kembalikan Semula) di Mode Terang */
    .fi-panel-admin .fi-ta-table th,
    .fi-panel-admin .fi-ta-table th span,
    .fi-panel-admin .fi-ta-table td,
    .fi-panel-admin .fi-ta-table td span,
    .fi-panel-admin .fi-ta-text-item {
        color: #0F172A;
    }

    .fi-panel-admin .fi-btn.fi-color-gray:not(.fi-outlined) {
        background-color: #FFFFFF !important;
        color: #0F172A !important;
        border: 1px solid #94A3B8 !important;
        box-shadow: none !important;
    }

    .fi-panel-admin .fi-btn.fi-color-gray:not(.fi-outlined):hover {
        background-color: #F1F5F9 !important;
        color: #0B4F8A !important;
    }
</style>
