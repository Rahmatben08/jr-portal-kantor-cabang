<?php

namespace App\Livewire;

use App\Models\ClaimRule;
use App\Models\ClaimScenario;
use App\Services\GuideResolver;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app', ['title' => 'Panduan Dokumen Santunan'])]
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

    public function chooseScenario(string $code): void
    {
        $this->scenario = $code;
    }

    public function proceedToStep2(): void
    {
        $this->step = 2;
    }

    public function selectScenario(string $code): void
    {
        $this->scenario = $code;
        $this->step = 2;
    }

    public function chooseCoverage(string $type, ?string $mode = null): void
    {
        $this->coverageType = $type;

        if ($mode !== null && in_array($mode, ['land', 'sea', 'air'], true)) {
            $this->transportMode = $mode;
        }
    }

    public function proceedToStep3(): void
    {
        $this->step = 3;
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
        $deadlineRule = null;

        if ($this->step === 3) {
            $guideData = $resolver->resolve(
                scenarioCode: $this->scenario,
                coverageType: $this->coverageType,
                transportMode: $this->transportMode
            );

            $deadlineCode = $this->coverageType === 'public_transport'
                ? 'EXPIRATION_LIMIT_PUB'
                : 'EXPIRATION_LIMIT_ROAD';

            $deadlineRule = ClaimRule::query()
                ->with('regulation')
                ->where('code', $deadlineCode)
                ->first();
        }

        return view('livewire.claim-guide-wizard', [
            'scenarios' => $scenarios,
            'guideData' => $guideData,
            'deadlineRule' => $deadlineRule,
        ]);
    }
}
