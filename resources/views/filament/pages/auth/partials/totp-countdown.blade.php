<p
    x-data="{
        remaining: 30 - (Math.floor(Date.now() / 1000) % 30),
        init() {
            setInterval(() => {
                this.remaining = 30 - (Math.floor(Date.now() / 1000) % 30);
            }, 1000);
        },
        formatted() {
            return String(this.remaining).padStart(2, '0');
        }
    }"
    class="font-medium text-[12px] leading-[18px] text-[#64748B] text-center -mt-1"
>
    Kode berlaku selama 00:<span x-text="formatted()">30</span>
</p>
