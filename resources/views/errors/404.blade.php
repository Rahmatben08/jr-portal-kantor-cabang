<x-app-layout title="Halaman Tidak Ditemukan (404)">
    <section
        aria-labelledby="error-404-heading"
        class="flex flex-col items-center justify-center gap-4 px-6 sm:px-10 py-[60px] sm:py-16 min-h-[455px] text-center"
    >
        <p
            aria-hidden="true"
            class="text-[52px] sm:text-[64px] font-bold leading-[64px] sm:leading-[76px] text-[#0B4F8A] tracking-tight"
        >
            404
        </p>

        <h1
            id="error-404-heading"
            class="text-[22px] sm:text-[28px] font-bold leading-[28px] sm:leading-[36px] text-[#0F172A] max-w-[560px]"
        >
            Maaf, halaman ini tidak ditemukan
        </h1>

        <p class="text-[15px] sm:text-[16px] font-normal leading-[22px] sm:leading-[24px] text-[#475569] max-w-[560px]">
            Halaman yang Anda cari mungkin sudah dipindahkan atau tidak tersedia. Anda bisa kembali ke beranda untuk melanjutkan.
        </p>

        <div class="flex items-center justify-center w-full sm:w-auto pt-2">
            <a
                href="{{ route('public.home') }}"
                class="inline-flex items-center justify-center w-full sm:w-[208px] h-12 px-6 rounded-[8px] bg-[#0B4F8A] hover:bg-[#083B66] text-[16px] font-semibold text-white transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
            >
                Kembali ke Beranda
            </a>
        </div>
    </section>
</x-app-layout>
