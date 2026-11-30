<?php

namespace App\Models;

use App\Models\Concerns\OrdersChronologically;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    use HasFactory, OrdersChronologically;

    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'action',
        'subject_type',
        'subject_id',
        'changes',
        'ip_hash',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'changes' => 'array',
            'created_at' => 'immutable_datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Menghitung hash alamat IP dengan HMAC-SHA256 berkunci APP_KEY.
     * Mengembalikan null bila IP kosong/tidak tersedia (tidak pernah meng-hash string kosong).
     */
    public static function hashIp(?string $ip): ?string
    {
        if ($ip === null) {
            return null;
        }

        $normalized = trim($ip);

        if ($normalized === '') {
            return null;
        }

        return hash_hmac('sha256', $normalized, (string) config('app.key'));
    }

    /**
     * Menghitung ip_hash untuk permintaan HTTP saat ini; mengembalikan null pada konteks CLI/queue.
     */
    public static function hashCurrentRequestIp(): ?string
    {
        if (app()->runningInConsole() && ! app()->runningUnitTests()) {
            return null;
        }

        return self::hashIp(request()->ip());
    }
}
