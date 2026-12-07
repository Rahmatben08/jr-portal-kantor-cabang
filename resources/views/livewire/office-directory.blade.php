<div class="bg-[#F8FAFC]">
    <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-12 py-6 lg:py-10 flex flex-col gap-4">
        <!-- Tajuk Halaman (Figma 58:105 Desktop & 151:9 Mobile) -->
        <h1 class="font-bold text-[24px] leading-[30px] text-[#1E293B] lg:text-[30px] lg:leading-[40px] lg:text-[#0B4F8A]">
            <span class="lg:hidden">Temukan kantor layanan</span>
            <span class="hidden lg:inline">Temukan kantor Jasa Raharja terdekat</span>
        </h1>

        <p class="lg:hidden text-[14px] font-normal leading-[20px] text-[#475569]">
            Cari alamat dan jam layanan kantor cabang Jasa Raharja di Indonesia.
        </p>
        <p class="hidden lg:block text-[16px] font-normal leading-[24px] text-[#475569]">
            Cari alamat, nomor telepon, dan jam layanan kantor cabang atau perwakilan Jasa Raharja.
        </p>

        <!-- Panel Pencarian & Filter (Figma 58:132 Desktop & 151:42 Mobile) -->
        <form
            wire:submit.prevent="$refresh"
            class="bg-white border border-[#E2E8F0] rounded-[12px] p-4 lg:px-5 lg:py-4 flex flex-col lg:flex-row lg:items-end gap-3"
        >
            <!-- Field 1: Kata Kunci -->
            <div class="flex flex-col gap-1.5 flex-1 lg:max-w-[400px]">
                <label
                    for="search-keyword"
                    class="text-[13px] lg:text-[14px] font-semibold text-[#1E293B] lg:text-[#0F172A]"
                >
                    <span class="lg:hidden">Cari kota atau nama kantor</span>
                    <span class="hidden lg:inline">Cari nama kantor atau kota</span>
                </label>
                <input
                    id="search-keyword"
                    type="search"
                    wire:model.live.debounce.300ms="keyword"
                    placeholder="Cari nama kantor atau kota…"
                    class="w-full h-12 lg:h-11 px-3.5 rounded-[8px] bg-white border-[1.5px] border-[#64748B] text-[14px] lg:text-[15px] text-[#0F172A] placeholder:text-[#64748B] focus:outline-hidden focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20"
                />
            </div>

            <!-- Field 2: Provinsi -->
            <div class="flex flex-col gap-1.5 lg:w-[284px]">
                <label
                    for="filter-province"
                    class="text-[13px] font-semibold text-[#1E293B]"
                >
                    Provinsi
                </label>
                <select
                    id="filter-province"
                    wire:model.live="province"
                    class="w-full min-h-12 lg:min-h-11 px-3.5 py-3 lg:py-2.5 leading-[22px] rounded-[8px] bg-white border border-[#64748B] text-[14px] text-[#0F172A] focus:outline-hidden focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20"
                >
                    <option value="">Provinsi: Semua</option>
                    @foreach ($filterOptions['provinces'] as $prov)
                        <option value="{{ $prov }}">Provinsi: {{ $prov }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Field 3: Kategori Kantor -->
            <div class="flex flex-col gap-1.5 lg:w-[260px]">
                <label
                    for="filter-type"
                    class="text-[13px] font-semibold text-[#1E293B]"
                >
                    Kategori kantor
                </label>
                <select
                    id="filter-type"
                    wire:model.live="type"
                    class="w-full min-h-12 lg:min-h-11 px-3.5 py-3 lg:py-2.5 leading-[22px] rounded-[8px] bg-white border border-[#64748B] text-[14px] text-[#0F172A] focus:outline-hidden focus:border-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20"
                >
                    <option value="">Kategori: Semua</option>
                    @foreach ($filterOptions['types'] as $t)
                        <option value="{{ $t['value'] }}">Kategori: {{ $t['label'] }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Tombol Cari Kantor -->
            <button
                type="submit"
                class="inline-flex items-center justify-center h-12 lg:h-11 lg:w-[164px] px-3.5 rounded-[8px] bg-[#0B4F8A] hover:bg-[#083B66] text-[14px] font-bold text-white transition-colors shrink-0 cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
            >
                Cari kantor
            </button>
        </form>

        <!-- Daftar Kartu Kantor atau State Kosong 02b -->
        @if ($offices->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6">
                @foreach ($offices as $office)
                    <x-office-card :office="$office" />
                @endforeach
            </div>

            @if ($offices->hasPages())
                <div class="pt-4">
                    {{ $offices->links() }}
                </div>
            @endif
        @else
            <!-- State Kosong 02b-Direktori-Tanpa-Hasil (Figma 141:9 Desktop & 231:2509 Mobile) -->
            <section
                aria-live="polite"
                class="bg-white border border-[#CBD5E1] lg:border-[#E2E8F0] rounded-[12px] lg:rounded-[10px] px-6 py-7 lg:p-8 min-h-[264px] flex flex-col items-center justify-center gap-4 text-center"
            >
                <h2 class="font-bold text-[18px] leading-[26px] lg:text-[22px] lg:leading-[28px] text-[#0F172A]">
                    <span class="lg:hidden">Cabang belum ditemukan</span>
                    <span class="hidden lg:inline">Kantor cabang belum ditemukan</span>
                </h2>

                <p class="text-[14px] leading-[22px] lg:text-[15px] lg:leading-[24px] text-[#475569] max-w-[760px]">
                    @if (filled($keyword))
                        Kami belum menemukan kantor cabang untuk “{{ $keyword }}”. Coba periksa ejaan nama kabupaten atau kota, atau pilih provinsi lain.
                    @else
                        Kami belum menemukan kantor cabang yang sesuai dengan filter yang dipilih. Coba ubah atau hapus filter pencarian.
                    @endif
                </p>

                <button
                    type="button"
                    wire:click="resetFilters"
                    class="lg:hidden inline-flex items-center justify-center h-12 min-h-11 px-6 rounded-[8px] bg-[#E0F2FE] hover:bg-[#BAE6FD] text-[14px] font-semibold text-[#0B4F8A] transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                >
                    Hapus pencarian
                </button>

                <button
                    type="button"
                    wire:click="resetFilters"
                    class="hidden lg:inline-flex items-center justify-center h-11 w-[180px] rounded-[6px] bg-white border border-[#0B4F8A] border-l-4 hover:bg-[#EFF6FF] text-[14px] font-bold text-[#0B4F8A] transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
                >
                    Ulangi pencarian
                </button>
            </section>
        @endif
    </div>
</div>
