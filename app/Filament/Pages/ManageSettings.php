<?php

namespace App\Filament\Pages;

use App\Models\AuditLog;
use App\Models\Setting;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static UnitEnum|string|null $navigationGroup = 'Pengaturan & Akses';

    protected static ?string $navigationLabel = 'Pengaturan Sistem';

    protected static ?string $title = 'Pengaturan Sistem & Parameter Layanan';

    protected string $view = 'filament.pages.manage-settings';

    public int $sla_first_response_days = 1;

    public int $auto_close_days = 14;

    public int $anonymize_after_months = 12;

    public string $consent_version = '1.0';

    public string $consent_text = '';

    public static function canAccess(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public function mount(): void
    {
        $this->sla_first_response_days = max(1, (int) Setting::getValue('sla_first_response_days', 1));
        $this->auto_close_days = (int) Setting::getValue('auto_close_days', 14);
        $this->anonymize_after_months = (int) Setting::getValue('anonymize_after_months', 12);
        $this->consent_version = (string) Setting::getValue('consent_version', '1.0');
        $this->consent_text = (string) Setting::getValue('consent_text', 'Dengan mengirimkan formulir ini, saya menyetujui pemrosesan data identitas dan kontak semata-mata untuk keperluan konsultasi santunan PT Jasa Raharja sesuai UU No. 27/2022 tentang Perlindungan Data Pribadi.');
    }

    public function save(): void
    {
        $oldConsentText = (string) Setting::getValue('consent_text', '');
        $oldConsentVersion = (string) Setting::getValue('consent_version', '1.0');

        // Jika teks persetujuan berubah, otomatis naikkan consent_version (BL-6.4)
        if (trim($this->consent_text) !== trim($oldConsentText) && filled($oldConsentText)) {
            $parts = explode('.', $oldConsentVersion);
            $major = ((int) $parts[0]) ?: 1;
            $minor = (int) ($parts[1] ?? 0) + 1;
            $this->consent_version = "{$major}.{$minor}";
        }

        $this->sla_first_response_days = max(1, $this->sla_first_response_days);

        Setting::query()->updateOrCreate(['key' => 'sla_first_response_days'], ['value' => $this->sla_first_response_days]);
        Setting::query()->whereIn('key', ['sla_response_hours', 'sla_first_response_hours'])->delete();
        Setting::query()->updateOrCreate(['key' => 'auto_close_days'], ['value' => $this->auto_close_days]);
        Setting::query()->updateOrCreate(['key' => 'anonymize_after_months'], ['value' => $this->anonymize_after_months]);
        Setting::query()->updateOrCreate(['key' => 'consent_text'], ['value' => $this->consent_text]);
        Setting::query()->updateOrCreate(['key' => 'consent_version'], ['value' => $this->consent_version]);

        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'action' => 'settings.updated',
            'subject_type' => Setting::class,
            'subject_id' => null,
            'changes' => [
                'sla_first_response_days' => $this->sla_first_response_days,
                'auto_close_days' => $this->auto_close_days,
                'anonymize_after_months' => $this->anonymize_after_months,
                'consent_version' => $this->consent_version,
            ],
            'ip_hash' => AuditLog::hashCurrentRequestIp(),
            'created_at' => now(),
        ]);

        Notification::make()
            ->title('Pengaturan sistem berhasil disimpan.')
            ->success()
            ->send();
    }
}
