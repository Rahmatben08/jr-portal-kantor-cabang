<?php

namespace App\Services;

use App\Enums\BenefitCoverageType;
use App\Enums\TransportMode;
use App\Models\BenefitRule;
use App\Models\ClaimScenario;
use App\Models\Document;
use Illuminate\Support\Collection;

class GuideResolver
{
    /**
     * Menyelesaikan rincian panduan santunan (skenario, persyaratan dokumen, dan hak santunan).
     *
     * @return array{
     *     scenario: ClaimScenario|null,
     *     documents: Collection<int, Document>,
     *     benefits: Collection<int, BenefitRule>,
     *     comparison: array{road_traffic: Collection<int, BenefitRule>, public_transport: Collection<int, BenefitRule>}|null,
     *     coverage_type: string,
     *     transport_mode: string|null
     * }
     */
    public function resolve(string $scenarioCode, string $coverageType = 'road_traffic', ?string $transportMode = null): array
    {
        $scenario = ClaimScenario::query()
            ->with(['documents' => fn ($q) => $q->orderBy('scenario_documents.sort')])
            ->where('code', $scenarioCode)
            ->first();

        $documents = $scenario?->documents ?? collect();

        // Bila pemohon belum yakin ("unknown"), siapkan komparasi kedua rezim berdampingan
        if ($coverageType === 'unknown') {
            $roadBenefits = $this->queryBenefits($scenarioCode, BenefitCoverageType::RoadTraffic->value);
            $pubBenefits = $this->queryBenefits($scenarioCode, BenefitCoverageType::PublicTransport->value, $transportMode ?? 'land');

            return [
                'scenario' => $scenario,
                'documents' => $documents,
                'benefits' => collect(),
                'comparison' => [
                    'road_traffic' => $roadBenefits,
                    'public_transport' => $pubBenefits,
                ],
                'coverage_type' => 'unknown',
                'transport_mode' => $transportMode,
            ];
        }

        $benefits = $this->queryBenefits($scenarioCode, $coverageType, $transportMode);

        return [
            'scenario' => $scenario,
            'documents' => $documents,
            'benefits' => $benefits,
            'comparison' => null,
            'coverage_type' => $coverageType,
            'transport_mode' => $transportMode,
        ];
    }

    /**
     * Mengambil daftar aturan santunan sesuai skenario, tipe perlindungan, dan moda angkutan.
     *
     * @return Collection<int, BenefitRule>
     */
    protected function queryBenefits(string $scenarioCode, string $coverageType, ?string $transportMode = null): Collection
    {
        $query = BenefitRule::query()
            ->with('regulation')
            ->where('coverage_type', $coverageType);

        if ($coverageType === BenefitCoverageType::PublicTransport->value && ! empty($transportMode)) {
            $query->where('transport_mode', $transportMode);
        }

        // Filter berdasarkan jenis hak santunan skenario
        $kindCodes = match ($scenarioCode) {
            'luka' => ['MEDICAL', 'AMBULANCE', 'FIRST_AID'],
            'cacat' => ['PERM_DISABILITY', 'MEDICAL', 'AMBULANCE', 'FIRST_AID'],
            'meninggal' => ['DEATH', 'AMBULANCE', 'FIRST_AID'],
            'kubur' => ['BURIAL'],
            default => [],
        };

        if (! empty($kindCodes)) {
            $query->where(function ($q) use ($kindCodes): void {
                foreach ($kindCodes as $codePrefix) {
                    $q->orWhere('code', 'LIKE', "{$codePrefix}%");
                }
            });
        }

        return $query->orderBy('amount', 'desc')->get();
    }
}
