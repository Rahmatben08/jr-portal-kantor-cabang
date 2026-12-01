<x-app-layout title="Kendala Sementara (500)">
    <section
        aria-labelledby="error-500-heading"
        class="flex flex-col items-center justify-center gap-4 px-6 sm:px-10 py-10 sm:py-14 min-h-[438px] sm:min-h-[455px] text-center"
    >
        <p
            aria-hidden="true"
            class="text-[40px] sm:text-[56px] font-bold leading-[48px] sm:leading-[64px] text-[#DC2626] tracking-tight"
        >
            500
        </p>

        <h1
            id="error-500-heading"
            class="text-[22px] sm:text-[28px] font-bold leading-[28px] sm:leading-[36px] text-[#0F172A] max-w-[560px]"
        >
            Maaf, ada kendala sementara
        </h1>

        <div class="text-[15px] sm:text-[16px] font-normal leading-[22px] sm:leading-[26px] text-[#475569] max-w-[560px]">
            <p>Halaman ini belum bisa dimuat karena ada kendala sementara pada sistem portal kami.</p>
            <p>Coba lagi beberapa saat lagi, atau kembali ke beranda.</p>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 w-full sm:w-auto pt-2">
            <button
                type="button"
                onclick="window.location.reload()"
                class="inline-flex items-center justify-center w-full sm:w-[160px] h-12 px-6 rounded-[8px] bg-[#0B4F8A] hover:bg-[#083B66] text-[16px] font-semibold text-white transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
            >
                Coba Lagi
            </button>

            <a
                href="{{ route('public.home') }}"
                class="inline-flex items-center justify-center w-full sm:w-[160px] h-12 px-6 rounded-[8px] bg-white border-[1.5px] border-[#CBD5E1] hover:bg-[#F8FAFC] hover:border-[#94A3B8] text-[16px] font-semibold text-[#0F172A] transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
            >
                Ke Beranda
            </a>
        </div>
    </section>
</x-app-layout>
