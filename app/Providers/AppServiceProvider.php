<?php

namespace App\Providers;

use App\Listeners\RecordUserLogin;
use App\Models\Consultation;
use App\Models\Office;
use App\Models\Setting;
use App\Models\User;
use App\Observers\ConsultationObserver;
use App\Observers\OfficeObserver;
use App\Observers\SettingObserver;
use Illuminate\Auth\Events\Login;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Mencegah N+1 query dan pembuangan atribut diam-diam di lingkungan non-produksi
        Model::preventLazyLoading(! $this->app->isProduction());
        Model::preventSilentlyDiscardingAttributes(! $this->app->isProduction());

        // Mendaftarkan Observers model bisnis
        Office::observe(OfficeObserver::class);
        Consultation::observe(ConsultationObserver::class);
        Setting::observe(SettingObserver::class);

        // Mendaftarkan pencatatan audit saat login staf (AC-E1.1)
        Event::listen(Login::class, RecordUserLogin::class);

        // Membatasi endpoint diagnostik audit privasi hanya untuk Admin Pusat aktif
        Gate::define('view-privacy-audit', static fn (User $user): bool => $user->is_active && $user->isSuperAdmin());
    }
}
