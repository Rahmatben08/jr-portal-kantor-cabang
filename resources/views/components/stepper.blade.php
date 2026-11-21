@props([
    'steps' => [],
    'current' => 1,
])

<nav aria-label="Tahapan Panduan Santunan" class="w-full my-6">
    <ol class="flex items-center justify-between w-full">
        @foreach ($steps as $index => $step)
            @php
                $stepNumber = $index + 1;
                $isCompleted = $stepNumber < $current;
                $isCurrent = $stepNumber === $current;
                $isUpcoming = $stepNumber > $current;
            @endphp

            <li class="relative flex items-center grow {{ ! $loop->last ? 'after:content-[\'\'] after:w-full after:h-0.5 after:mx-2 sm:after:mx-4 ' . ($isCompleted ? 'after:bg-[#0B4F8A]' : 'after:bg-slate-200') : '' }}">
                <div class="flex items-center gap-2" @if($isCurrent) aria-current="step" @endif>
                    <!-- Lingkaran Angka / Centang -->
                    <span class="w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center font-bold text-xs sm:text-sm shrink-0 transition-colors {{ $isCompleted ? 'bg-[#0B4F8A] text-white' : ($isCurrent ? 'bg-[#0B4F8A] text-white ring-4 ring-sky-100' : 'bg-slate-100 text-slate-500 border border-slate-300') }}">
                        @if ($isCompleted)
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                        @else
                            {{ $stepNumber }}
                        @endif
                    </span>

                    <!-- Label Langkah -->
                    <span class="hidden md:inline-block text-xs sm:text-sm font-semibold {{ $isCurrent ? 'text-[#0B4F8A]' : ($isCompleted ? 'text-slate-800' : 'text-slate-400') }}">
                        {{ $step }}
                    </span>
                </div>
            </li>
        @endforeach
    </ol>
</nav>
