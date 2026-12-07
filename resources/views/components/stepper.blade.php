@props([
    'steps' => [],
    'current' => 1,
    'interactive' => false,
])

<nav aria-label="Tahapan panduan santunan" class="hidden lg:block w-full">
    <ol class="flex items-center gap-6 min-h-11">
        @foreach ($steps as $index => $label)
            @php
                $stepNumber = $index + 1;
                $isActiveOrDone = $stepNumber <= $current;
                $isCurrent = $stepNumber === $current;
                $canClick = $interactive && $stepNumber < $current;
            @endphp

            <li class="flex items-center">
                @if ($canClick)
                    <button
                        type="button"
                        wire:click="goToStep({{ $stepNumber }})"
                        class="inline-flex items-center gap-2 min-h-11 cursor-pointer group focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B4F8A] rounded-[6px]"
                    >
                        <span class="w-7 h-7 rounded-full bg-[#0B4F8A] text-white text-[12px] font-medium flex items-center justify-center shrink-0">
                            {{ $stepNumber }}
                        </span>
                        <span class="text-[14px] font-bold text-[#0F172A] group-hover:text-[#0B4F8A] transition-colors whitespace-nowrap">
                            {{ $label }}
                        </span>
                    </button>
                @else
                    <div
                        class="inline-flex items-center gap-2 min-h-11"
                        @if ($isCurrent) aria-current="step" @endif
                    >
                        <span
                            class="w-7 h-7 rounded-full text-[12px] font-medium flex items-center justify-center shrink-0 {{ $isActiveOrDone ? 'bg-[#0B4F8A] text-white' : 'bg-[#F1F5F9] border border-[#64748B] text-[#475569]' }}"
                        >
                            {{ $stepNumber }}
                        </span>
                        <span
                            class="text-[14px] font-bold whitespace-nowrap {{ $isActiveOrDone ? 'text-[#0F172A]' : 'text-[#64748B]' }}"
                        >
                            {{ $label }}
                        </span>
                    </div>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
