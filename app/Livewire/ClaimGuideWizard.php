<?php

namespace App\Livewire;

use App\Models\ClaimScenario;
use App\Services\GuideResolver;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app', ['title' => 'Panduan Hak Santunan & Persyaratan Klaim'])]
class ClaimGuideWizard extends Component
{
    #[Url]
    public int $step = 1;

    #[Url]
    public string $scenario = 'luka';

    #[Url]
    public string $coverageType = 'road_traffic'; // road_traffic, public_transport, unknown

    #[Url]
    public string $transportMode = 'land'; // land, sea, air

    public function selectScenario(string $code): void
    {
        $this->scenario = $code;
        $this->step = 2;
    }

    public function selectCoverage(string $type, ?string $mode = 'land'): void
    {
        $this->coverageType = $type;
        $this->transportMode = $mode ?: 'land';
        $this->step = 3;
    }

    public function goToStep(int $step): void
    {
        if ($step >= 1 && $step <= 3) {
            $this->step = $step;
        }
    }

    public function resetWizard(): void
    {
        $this->step = 1;
        $this->scenario = 'luka';
        $this->coverageType = 'road_traffic';
        $this->transportMode = 'land';
    }

    public function render(GuideResolver $resolver): View
    {
        $scenarios = ClaimScenario::query()->where('is_active', true)->orderBy('sort')->get();

        $guideData = [];
        if ($this->step === 3) {
            $guideData = $resolver->resolve(
                scenarioCode: $this->scenario,
                coverageType: $this->coverageType,
                transportMode: $this->transportMode
            );
        }

        return view('livewire.claim-guide-wizard', [
            'scenarios' => $scenarios,
            'guideData' => $guideData,
        ]);
    }
}
