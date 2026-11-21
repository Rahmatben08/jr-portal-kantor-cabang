<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <!-- Breadcrumb Navigasi -->
    <x-breadcrumb :items="[['label' => 'Kantor Cabang']]" />

    <!-- Header Halaman -->
    <div class="space-y-2">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Direktori Kantor Cabang & Kantor Pelayanan
        </h1>
        <p class="text-sm sm:text-base text-slate-600 max-w-3xl leading-relaxed">
            Temukan lokasi kantor cabang, kantor wilayah, dan kantor pelayanan PT Jasa Raharja di seluruh wilayah Indonesia untuk pengurusan informasi hak santunan dan konsultasi klaim.
        </p>
    </div>

    <!-- Panel Filter & Pencarian -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 shadow-xs space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Pencarian Kata Kunci -->
            <div class="space-y-1.5 sm:col-span-2 lg:col-span-1">
                <label for="search-keyword" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Kata Kunci / Nama / Kota
                </label>
                <div class="relative">
                    <input
                        id="search-keyword"
                        type="search"
                        wire:model.live.debounce.300ms="keyword"
                        placeholder="Contoh: Palembang, Rivai..."
                        class="w-full min-h-11 pl-9 pr-3.5 py-2.5 bg-white border border-slate-400 rounded-lg text-sm text-slate-900 focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                    />
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                </div>
            </div>

            <!-- Filter Provinsi -->
            <div class="space-y-1.5">
                <label for="filter-province" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Provinsi
                </label>
                <select
                    id="filter-province"
                    wire:model.live="province"
                    class="w-full min-h-11 px-3.5 py-2.5 bg-white border border-slate-400 rounded-lg text-sm text-slate-900 focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                >
                    <option value="">Semua Provinsi</option>
                    @foreach ($filterOptions['provinces'] as $prov)
                        <option value="{{ $prov }}">{{ $prov }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Kota -->
            <div class="space-y-1.5">
                <label for="filter-city" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Kota / Kabupaten
                </label>
                <select
                    id="filter-city"
                    wire:model.live="city"
                    class="w-full min-h-11 px-3.5 py-2.5 bg-white border border-slate-400 rounded-lg text-sm text-slate-900 focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                >
                    <option value="">Semua Kota/Kabupaten</option>
                    @foreach ($filterOptions['cities'] as $c)
                        <option value="{{ $c }}">{{ $c }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Jenis Kantor -->
            <div class="space-y-1.5">
                <label for="filter-type" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Jenis Kantor
                </label>
                <select
                    id="filter-type"
                    wire:model.live="type"
                    class="w-full min-h-11 px-3.5 py-2.5 bg-white border border-slate-400 rounded-lg text-sm text-slate-900 focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 transition-colors"
                >
                    <option value="">Semua Jenis Kantor</option>
                    @foreach ($filterOptions['types'] as $t)
                        <option value="{{ $t['value'] }}">{{ $t['label'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        @if ($keyword || $province || $city || $type)
            <div class="flex items-center justify-between pt-3 border-t border-slate-100 flex-wrap gap-2">
                <span class="text-xs text-slate-500">
                    Filter aktif:
                    <strong>{{ implode(', ', array_filter([$keyword, $province, $city, $type])) }}</strong>
                </span>
                <button
                    type="button"
                    wire:click="resetFilters"
                    class="text-xs font-semibold text-[#0B4F8A] hover:underline inline-flex items-center gap-1 cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Atur Ulang Filter
                </button>
            </div>
        @endif
    </div>

    <!-- Ringkasan Hasil & Daftar Kartu Kantor -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <p class="text-xs sm:text-sm font-medium text-slate-600">
                Menampilkan <strong class="text-slate-900">{{ $offices->total() }}</strong> kantor terdaftar
            </p>
        </div>

        @if ($offices->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($offices as $office)
                    <x-office-card :office="$office" />
                @endforeach
            </div>

            <!-- Paginasi Halaman -->
            <div class="pt-6">
                {{ $offices->links() }}
            </div>
        @else
            <!-- Keadaan Kosong (Empty State) -->
            <div class="bg-white rounded-xl border border-slate-200 p-12 text-center space-y-4 shadow-xs">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 mx-auto flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                </div>
                <div class="space-y-1">
                    <h3 class="text-base font-bold text-slate-900">Kantor Tidak Ditemukan</h3>
                    <p class="text-sm text-slate-500 max-w-md mx-auto">
                        Tidak ada kantor yang cocok dengan kriteria pencarian Anda. Coba periksa ejaan kata kunci atau atur ulang filter pencarian.
                    </p>
                </div>
                <div>
                    <x-button variant="outline" wire:click="resetFilters">
                        Atur Ulang Filter
                    </x-button>
                </div>
            </div>
        @endif
    </div>
</div>
