@props([
    'documents' => [],
])

<div class="space-y-3" x-data="{ checkedDocs: [] }">
    @foreach ($documents as $doc)
        @php
            $docId = is_array($doc) ? ($doc['id'] ?? $loop->index) : $doc->id;
            $docName = is_array($doc) ? $doc['name'] : $doc->name;
            $docDesc = is_array($doc) ? ($doc['description'] ?? null) : $doc->description;
            $isRequired = is_array($doc) ? ($doc['pivot']['is_required'] ?? $doc['is_required'] ?? true) : ($doc->pivot->is_required ?? true);
            $note = is_array($doc) ? ($doc['pivot']['note'] ?? $doc['condition_note'] ?? null) : ($doc->pivot->note ?? $doc->condition_note ?? null);
            $isConditional = is_array($doc) ? ($doc['is_conditional'] ?? false) : $doc->is_conditional;
        @endphp

        <label class="flex items-start gap-3.5 p-3.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50/80 transition-all cursor-pointer shadow-xs group">
            <input
                type="checkbox"
                value="{{ $docId }}"
                x-model="checkedDocs"
                class="w-5 h-5 mt-0.5 rounded border-slate-400 text-[#0B4F8A] focus:ring-2 focus:ring-[#0B4F8A]/20 shrink-0 transition-colors"
            />
            <div class="space-y-1 grow">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <span class="font-semibold text-sm text-slate-900 group-hover:text-[#0B4F8A] transition-colors">
                        {{ $docName }}
                    </span>
                    @if ($isRequired && ! $isConditional)
                        <x-badge type="success" :dot="true">Wajib</x-badge>
                    @else
                        <x-badge type="warning" :dot="true">Bersyarat</x-badge>
                    @endif
                </div>

                @if ($docDesc)
                    <p class="text-xs text-slate-600 leading-relaxed">{{ $docDesc }}</p>
                @endif

                @if ($note)
                    <p class="text-xs text-amber-800 bg-amber-50 border border-amber-200/60 rounded px-2.5 py-1 mt-1 leading-normal">
                        <strong>Ketentuan:</strong> {{ $note }}
                    </p>
                @endif
            </div>
        </label>
    @endforeach
</div>
