{{-- Form bersama testimoni (variabel: $testimonial = null saat create) --}}
@php $model = $testimonial ?? null; @endphp

<div>
    <label for="name" class="text-sm font-semibold text-stone-700">Nama Pelanggan *</label>
    <input id="name" name="name" type="text" value="{{ old('name', $model?->name) }}" required
        placeholder="cth: Sari Wulandari"
        class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
    @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label for="place" class="text-sm font-semibold text-stone-700">Asal (opsional)</label>
        <input id="place" name="place" type="text" value="{{ old('place', $model?->place) }}"
            placeholder="cth: Sungai Gelam"
            class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
    </div>
    <div>
        <label for="rating" class="text-sm font-semibold text-stone-700">Rating *</label>
        <select id="rating" name="rating" class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-orange-300">
            @for($i = 5; $i >= 1; $i--)
            <option value="{{ $i }}" @selected(old('rating', $model?->rating ?? 5) == $i)>{{ $i }} bintang</option>
            @endfor
        </select>
    </div>
</div>

<div>
    <label for="text" class="text-sm font-semibold text-stone-700">Isi Testimoni *</label>
    <textarea id="text" name="text" rows="4" required
        placeholder="Tuliskan ulasan pelanggan..."
        class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">{{ old('text', $model?->text) }}</textarea>
    @error('text') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
</div>

<label class="inline-flex items-center gap-2 text-sm font-semibold text-stone-700">
    <input type="hidden" name="is_visible" value="0">
    <input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $model?->is_visible ?? true)) class="w-4 h-4 accent-orange-600">
    Tampilkan di website
</label>
