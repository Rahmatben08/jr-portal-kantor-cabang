<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Services\BusinessHours;
use Illuminate\Contracts\View\View;

class OfficePublicController extends Controller
{
    /**
     * Menampilkan halaman detail profil kantor cabang atau kantor pelayanan.
     */
    public function show(string $slug, BusinessHours $businessHoursService): View
    {
        $office = Office::query()
            ->with(['parent', 'children' => fn ($q) => $q->where('is_active', true), 'hours'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $currentStatus = $businessHoursService->getStatus($office);

        return view('pages.office-detail', [
            'office' => $office,
            'currentStatus' => $currentStatus,
        ]);
    }
}
