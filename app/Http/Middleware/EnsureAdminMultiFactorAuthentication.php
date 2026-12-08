<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Filament\Auth\MultiFactor\MultiFactorChallenge;
use Filament\Facades\Filament;
use Illuminate\Http\Request;

class EnsureAdminMultiFactorAuthentication
{
    public function handle(Request $request, Closure $next): mixed
    {
        $user = Filament::auth()->user() ?? $request->user();

        if (! ($user instanceof User) || ! $user->is_active) {
            return $next($request);
        }

        if (! self::shouldEnforceForCurrentEnvironment()) {
            return $next($request);
        }

        if (! $user->requiresMultiFactorAuthentication()) {
            return $next($request);
        }

        if (MultiFactorChallenge::make()->hasEnabledProviders($user)) {
            return $next($request);
        }

        $setupUrl = Filament::getSetUpRequiredMultiFactorAuthenticationUrl();

        if (blank($setupUrl)) {
            abort(403, 'Autentikasi dua faktor (2FA) wajib diaktifkan sebelum mengakses panel admin.');
        }

        return redirect()->guest($setupUrl);
    }

    /**
     * Menentukan apakah kewajiban 2FA admin aktif pada lingkungan saat ini.
     * AUTH_REQUIRE_ADMIN_MFA=false hanya dihormati di local dan testing;
     * di luar keduanya (termasuk production/staging), 2FA admin selalu wajib.
     */
    public static function shouldEnforceForCurrentEnvironment(): bool
    {
        if (! app()->environment(['local', 'testing'])) {
            return true;
        }

        return (bool) config('auth.require_admin_mfa', true);
    }
}
