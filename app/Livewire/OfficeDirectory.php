<?php

namespace App\Livewire;

use App\Services\OfficeSearch;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app', ['title' => 'Direktori Kantor Cabang & Pelayanan'])]
class OfficeDirectory extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $keyword = '';

    #[Url(except: '')]
    public string $province = '';

    #[Url(except: '')]
    public string $city = '';

    #[Url(except: '')]
    public string $type = '';

    public function updatedKeyword(): void
    {
        $this->resetPage();
    }

    public function updatedProvince(): void
    {
        $this->city = ''; // Reset kota saat provinsi berganti
        $this->resetPage();
    }

    public function updatedCity(): void
    {
        $this->resetPage();
    }

    public function updatedType(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['keyword', 'province', 'city', 'type']);
        $this->resetPage();
    }

    public function render(OfficeSearch $searchService): View
    {
        $offices = $searchService->search(
            keyword: $this->keyword,
            province: $this->province,
            city: $this->city,
            type: $this->type,
            perPage: 9
        );

        $filterOptions = $searchService->getFilterOptions();

        return view('livewire.office-directory', [
            'offices' => $offices,
            'filterOptions' => $filterOptions,
        ]);
    }
}
