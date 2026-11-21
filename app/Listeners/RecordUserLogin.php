<?php

namespace App\Listeners;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Carbon;

class RecordUserLogin
{
    /**
     * Handle the event.
     */
    public function handle(Login $event): void
    {
        if ($event->user instanceof User) {
            $user = $event->user;

            // Perbarui last_login_at tanpa mengubah updated_at
            $user->timestamps = false;
            $user->update([
                'last_login_at' => Carbon::now('Asia/Jakarta'),
            ]);
            $user->timestamps = true;

            // Catat ke audit_logs (bebas data pribadi, hanya IP hash & guard)
            AuditLog::query()->create([
                'user_id' => $user->id,
                'action' => 'auth.login',
                'subject_type' => User::class,
                'subject_id' => $user->id,
                'changes' => [
                    'guard' => $event->guard,
                ],
                'ip_hash' => request()?->ip() ? hash('sha256', request()->ip()) : null,
                'created_at' => Carbon::now('Asia/Jakarta'),
            ]);
        }
    }
}
