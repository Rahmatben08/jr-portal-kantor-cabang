@props([
    'office',
])

<article class="bg-white border border-[#CBD5E1] rounded-[8px] p-5 flex flex-col justify-between gap-2.5 h-full hover:border-[#0B4F8A] transition-colors">
    <div class="flex flex-col gap-2.5">
        <!-- Kategori dan Status Verifikasi (Figma 449:3045 / 449:3075) -->
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center px-2 py-1 rounded-[4px] bg-[#EFF6FF] text-[#0B4F8A] text-[12px] font-medium leading-none">
                {{ $office->type->label() }}
            </span>

            @if ($office->verified_at !== null)
                <span class="inline-flex items-center px-2 py-1 rounded-[4px] bg-[#DCFCE7] text-[#14532D] text-[12px] font-medium leading-none">
                    Terverifikasi
                </span>
            @else
                <span class="inline-flex items-center px-2 py-1 rounded-[4px] bg-[#FEF3C7] text-[#78350F] text-[12px] font-medium leading-none">
                    Belum dikonfirmasi
                </span>
            @endif
        </div>

        <!-- Nama Kantor -->
        <h2 class="text-[16px] font-bold text-[#0F172A] leading-snug">
            {{ $office->name }}
        </h2>

        <!-- Alamat -->
        <p class="text-[14px] font-normal text-[#475569] leading-snug">
            {{ $office->address }}
        </p>

        <!-- Nomor Telepon (hanya tampil bila terisi sesuai Pengecualian b) -->
        @if (filled($office->phone))
            <p class="text-[13px] font-normal text-[#475569] leading-snug">
                Telepon: {{ $office->phone }}
            </p>
        @endif
    </div>

    <!-- Tombol Lihat Profil & Jam Layanan -->
    <a
        href="{{ route('public.offices.detail', ['slug' => $office->slug]) }}"
        class="mt-1 inline-flex items-center justify-center w-full h-11 px-4 rounded-[6px] bg-white border border-[#64748B] hover:border-[#0B4F8A] hover:bg-[#EFF6FF] text-[14px] font-semibold text-[#0B4F8A] transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A]"
    >
        Lihat profil &amp; jam layanan →
    </a>
</article>
