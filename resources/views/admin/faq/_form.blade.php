{{-- Form bersama FAQ (variabel: $faq = null saat create) --}}
@php $model = $faq ?? null; @endphp

<div>
    <label for="question" class="text-sm font-semibold text-stone-700">Pertanyaan *</label>
    <input id="question" name="question" type="text" value="{{ old('question', $model?->question) }}" required
        placeholder="cth: Apakah tersedia layanan pesan antar?"
        class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
    @error('question') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label for="answer" class="text-sm font-semibold text-stone-700">Jawaban *</label>
    <textarea id="answer" name="answer" rows="4" required
        placeholder="Jawaban lengkap dan jelas..."
        class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">{{ old('answer', $model?->answer) }}</textarea>
    @error('answer') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label for="sort_order" class="text-sm font-semibold text-stone-700">Urutan Tampil</label>
        <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $model?->sort_order ?? 0) }}"
            class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
    </div>
    <div class="flex items-end">
        <label class="inline-flex items-center gap-2 text-sm font-semibold text-stone-700">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $model?->is_active ?? true)) class="w-4 h-4 accent-orange-600">
            Tampilkan di website
        </label>
    </div>
</div>
