<div class="w-full flex-1 flex items-center justify-center px-5 lg:px-12 py-8 lg:py-12 {{ $this->isChallengingMultiFactor() ? 'bg-[#F1F5F9]' : 'bg-[#F8FAFC]' }}">
    @if ($this->isChallengingMultiFactor())
        {{-- Kartu Tantangan 2FA (Figma 142:9 — Desktop 1280px) --}}
        <section
            aria-labelledby="admin-mfa-heading"
            class="jr-admin-mfa-card w-full max-w-[460px] bg-white border border-[#E2E8F0] rounded-[16px] px-7 sm:px-10 py-7 flex flex-col items-center"
        >
            <span class="inline-flex items-center justify-center h-[28px] px-3.5 rounded-[14px] bg-[#EFF6FF] font-bold text-[11px] text-[#0B4F8A]">
                Keamanan akun · 2FA
            </span>

            <h1 id="admin-mfa-heading" class="mt-5 font-bold text-[22px] leading-[28px] text-[#0F172A] text-center">
                {{ $this->getHeading() }}
            </h1>

            <p class="mt-3 text-[13px] leading-[20px] text-[#64748B] text-center max-w-[380px]">
                Untuk masuk ke portal staf kantor cabang,<br>
                masukkan kode 6 digit dari Google Authenticator<br>
                atau Microsoft Authenticator di ponsel Anda.
            </p>

            <div class="mt-6 w-full">
                {{ $this->content }}
            </div>

            @if (! $this->isUsingAppRecoveryCode())
                <div class="mt-5 flex flex-col items-center text-center text-[12px] leading-[20px] font-medium">
                    <p class="text-[#5C6B80]">Sulit mengakses kode?</p>
                    <button
                        type="button"
                        wire:click="useAppRecoveryCode"
                        class="text-[#0B4F8A] hover:underline cursor-pointer bg-transparent border-0 p-0 font-medium text-[12px] leading-[20px] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] rounded-xs"
                    >
                        Gunakan kode pemulihan darurat
                    </button>
                </div>
            @endif
        </section>
    @else
        {{-- Kartu Masuk Panel Staf Cabang (Figma 69:2 — Desktop 1280px) --}}
        <section
            aria-labelledby="admin-login-heading"
            class="jr-admin-login-card w-full max-w-[544px] bg-white border border-[#E2E8F0] rounded-[16px] px-7 sm:px-9 py-8 flex flex-col gap-5"
        >
            <div class="flex flex-col gap-2">
                <h1 id="admin-login-heading" class="font-bold text-[24px] leading-[30px] text-[#0F172A]">
                    {{ $this->getHeading() }}
                </h1>
                <p class="text-[14px] leading-[20px] text-[#475569]">
                    {{ $this->getSubheading() }}
                </p>
            </div>

            <div class="bg-[#F1F5F9] border border-[#E2E8F0] rounded-[8px] px-3.5 py-3">
                <p class="text-[14px] leading-[20px] text-[#475569]">
                    Khusus petugas dan staf terdaftar. Demi keamanan akun Anda, aktivitas masuk dicatat dalam log audit kedinasan.
                </p>
            </div>

            <div class="w-full">
                {{ $this->content }}
            </div>
        </section>
    @endif

    <x-filament-actions::modals />
</div>
