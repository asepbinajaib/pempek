{{-- Form bersama untuk create & edit menu (variabel: $categories, $badges, $menu=null saat create) --}}
@php
    $model = $menu ?? null;
@endphp

<div>
    <label for="name" class="text-sm font-semibold text-stone-700">Nama Menu *</label>
    <input id="name" name="name" type="text" value="{{ old('name', $model?->name) }}" required
        placeholder="cth: Pempek Selam"
        class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
    @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label for="category" class="text-sm font-semibold text-stone-700">Kategori *</label>
        <select id="category" name="category" class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-orange-300">
            @foreach($categories as $c)
            <option value="{{ $c }}" @selected(old('category', $model?->category) === $c)>{{ $c }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="badge" class="text-sm font-semibold text-stone-700">Badge (opsional)</label>
        <select id="badge" name="badge" class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-orange-300">
            <option value="">- Tanpa badge -</option>
            @foreach($badges as $b)
            <option value="{{ $b }}" @selected(old('badge', $model?->badge) === $b)>{{ $b }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="grid grid-cols-3 gap-4">
    <div>
        <label for="price" class="text-sm font-semibold text-stone-700">Harga (Rp) *</label>
        <input id="price" name="price" type="number" min="0" step="100" value="{{ old('price', $model?->price) }}" required
            class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
        @error('price') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="old_price" class="text-sm font-semibold text-stone-700">Harga Sebelum Promo</label>
        <input id="old_price" name="old_price" type="number" min="0" step="100" value="{{ old('old_price', $model?->old_price) }}"
            placeholder="kosongkan jika bukan promo"
            class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
    </div>
    <div>
        <label for="unit" class="text-sm font-semibold text-stone-700">Satuan *</label>
        <input id="unit" name="unit" type="text" value="{{ old('unit', $model?->unit ?? 'porsi') }}" required
            placeholder="cth: porsi, pcs, 5 pcs"
            class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
    </div>
</div>

<div>
    <label for="description" class="text-sm font-semibold text-stone-700">Deskripsi *</label>
    <textarea id="description" name="description" rows="3" required
        placeholder="Deskripsi singkat yang menarik pembeli..."
        class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">{{ old('description', $model?->description) }}</textarea>
    @error('description') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label for="image" class="text-sm font-semibold text-stone-700">Foto Menu (maks 2 MB)</label>
    @if($model?->image_url)
    <div class="flex items-center gap-3 mt-2">
        <img src="{{ $model->image_url }}" alt="{{ $model->name }}" class="w-16 h-16 rounded-lg object-cover border border-amber-100">
        <p class="text-xs text-stone-400">Biarkan kosong untuk mempertahankan gambar saat ini.</p>
    </div>
    @endif
    <input id="image" name="image" type="file" accept="image/*"
        class="mt-2 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-amber-100 file:px-3 file:py-1.5 file:text-amber-800 file:font-semibold">
    @error('image') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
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
