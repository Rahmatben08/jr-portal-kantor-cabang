<?php

namespace App\Observers;

use App\Models\Setting;

class SettingObserver
{
    public function saved(Setting $setting): void
    {
        Setting::clearFooterOfficialChannelsCache();
    }

    public function deleted(Setting $setting): void
    {
        Setting::clearFooterOfficialChannelsCache();
    }
}
