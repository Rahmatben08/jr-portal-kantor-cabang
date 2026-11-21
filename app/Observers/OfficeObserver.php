<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\Office;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class OfficeObserver
{
    public function created(Office $office): void
    {
        $this->clearCache($office);

        if (auth()->check()) {
            AuditLog::query()->create([
                'user_id' => auth()->id(),
                'action' => 'office.created',
                'subject_type' => Office::class,
                'subject_id' => $office->id,
                'changes' => $office->getAttributes(),
                'ip_hash' => request()?->ip() ? hash('sha256', request()->ip()) : null,
                'created_at' => Carbon::now('Asia/Jakarta'),
            ]);
        }
    }

    public function updated(Office $office): void
    {
        $this->clearCache($office);

        if (auth()->check()) {
            AuditLog::query()->create([
                'user_id' => auth()->id(),
                'action' => 'office.updated',
                'subject_type' => Office::class,
                'subject_id' => $office->id,
                'changes' => $office->getChanges(),
                'ip_hash' => request()?->ip() ? hash('sha256', request()->ip()) : null,
                'created_at' => Carbon::now('Asia/Jakarta'),
            ]);
        }
    }

    public function deleted(Office $office): void
    {
        $this->clearCache($office);
    }

    public function restored(Office $office): void
    {
        $this->clearCache($office);
    }

    public function forceDeleted(Office $office): void
    {
        $this->clearCache($office);
    }

    protected function clearCache(Office $office): void
    {
        Cache::forget("office_{$office->slug}");
        Cache::forget('offices_directory_all');
        Cache::forget('offices_filter_options');
    }
}
