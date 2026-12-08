<?php

namespace App\Filament\Resources\Offices\Widgets;

use App\Models\AuditLog;
use App\Models\Office;
use Filament\Notifications\Notification;
use Filament\Widgets\Widget;
use Illuminate\Database\Eloquent\Model;

class OfficeVerificationStatusWidget extends Widget
{
    protected static bool $isLazy = false;

    protected string $view = 'filament.resources.offices.widgets.verification-status';

    protected int|string|array $columnSpan = 'full';

    public ?Model $record = null;

    public function getOffice(): ?Office
    {
        return $this->record instanceof Office ? $this->record : null;
    }

    public function canVerify(): bool
    {
        $office = $this->getOffice();

        return $office !== null && (auth()->user()?->can('update', $office) ?? false);
    }

    public function markAsVerified(): void
    {
        $office = $this->getOffice();
        abort_unless($office !== null && (auth()->user()?->can('update', $office) ?? false), 403);

        $now = now();
        $office->update([
            'verified_at' => $now,
            'hours_verified_at' => $now,
        ]);

        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'action' => 'office.verified',
            'subject_type' => Office::class,
            'subject_id' => $office->id,
            'changes' => [
                'verified_at' => $now->toIso8601String(),
            ],
            'ip_hash' => AuditLog::hashCurrentRequestIp(),
            'created_at' => $now,
        ]);

        $office->refresh();
        $this->dispatch('office-verified');

        Notification::make()
            ->title('Data kantor berhasil ditandai telah diverifikasi.')
            ->success()
            ->send();
    }
}
