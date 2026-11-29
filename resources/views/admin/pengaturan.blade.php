@extends('layouts.admin')

@section('title', 'Pengaturan')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">Pengaturan Website</h1>
    <p class="text-sm text-stone-500">Semua perubahan di sini langsung tampil di halaman utama website.</p>
</div>

<div class="bg-white rounded-2xl border border-amber-100 p-6 max-w-3xl">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-5">
        @csrf
        @method('PUT')

        <fieldset class="space-y-4">
            <legend class="text-sm font-bold text-orange-700 uppercase tracking-wide">Profil &amp; Kontak</legend>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="site_name" class="text-sm font-semibold text-stone-700">Nama Usaha *</label>
                    <input id="site_name" name="site_name" type="text" value="{{ old('site_name', $settings['site_name'] ?? '') }}" required class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
                <div>
                    <label for="hero_tagline" class="text-sm font-semibold text-stone-700">Tagline di Hero *</label>
                    <input id="hero_tagline" name="hero_tagline" type="text" value="{{ old('hero_tagline', $settings['hero_tagline'] ?? '') }}" required class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
                <div>
                    <label for="wa_number" class="text-sm font-semibold text-stone-700">Nomor WhatsApp (format 62xxx) *</label>
                    <input id="wa_number" name="wa_number" type="text" value="{{ old('wa_number', $settings['wa_number'] ?? '') }}" required placeholder="cth: 6285311451127" class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
                <div>
                    <label for="phone_display" class="text-sm font-semibold text-stone-700">Nomor Telepon (tampilan) *</label>
                    <input id="phone_display" name="phone_display" type="text" value="{{ old('phone_display', $settings['phone_display'] ?? '') }}" required placeholder="cth: 0853-1145-1127" class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
                <div class="sm:col-span-2">
                    <label for="address" class="text-sm font-semibold text-stone-700">Alamat *</label>
                    <input id="address" name="address" type="text" value="{{ old('address', $settings['address'] ?? '') }}" required class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
                <div class="sm:col-span-2">
                    <label for="maps_url" class="text-sm font-semibold text-stone-700">Link Google Maps</label>
                    <input id="maps_url" name="maps_url" type="url" value="{{ old('maps_url', $settings['maps_url'] ?? '') }}" placeholder="https://www.google.com/maps/..." class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
                <div class="sm:col-span-2">
                    <label for="hours" class="text-sm font-semibold text-stone-700">Jam Buka *</label>
                    <input id="hours" name="hours" type="text" value="{{ old('hours', $settings['hours'] ?? '') }}" required class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
            </div>
        </fieldset>

        <hr class="border-amber-100">

        <fieldset class="space-y-4">
            <legend class="text-sm font-bold text-orange-700 uppercase tracking-wide">Promo Banner</legend>
            <div>
                <label for="promo_title" class="text-sm font-semibold text-stone-700">Judul Promo</label>
                <input id="promo_title" name="promo_title" type="text" value="{{ old('promo_title', $settings['promo_title'] ?? '') }}" class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
            </div>
            <div>
                <label for="promo_text" class="text-sm font-semibold text-stone-700">Isi Promo</label>
                <textarea id="promo_text" name="promo_text" rows="2" class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">{{ old('promo_text', $settings['promo_text'] ?? '') }}</textarea>
            </div>
        </fieldset>

        <hr class="border-amber-100">

        <fieldset class="space-y-4">
            <legend class="text-sm font-bold text-orange-700 uppercase tracking-wide">Sosial Media</legend>
            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label for="instagram_url" class="text-sm font-semibold text-stone-700">Instagram</label>
                    <input id="instagram_url" name="instagram_url" type="url" value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}" placeholder="https://instagram.com/..." class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
                <div>
                    <label for="facebook_url" class="text-sm font-semibold text-stone-700">Facebook</label>
                    <input id="facebook_url" name="facebook_url" type="url" value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}" placeholder="https://facebook.com/..." class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
                <div>
                    <label for="tiktok_url" class="text-sm font-semibold text-stone-700">TikTok</label>
                    <input id="tiktok_url" name="tiktok_url" type="url" value="{{ old('tiktok_url', $settings['tiktok_url'] ?? '') }}" placeholder="https://tiktok.com/@..." class="mt-1 w-full rounded-lg border border-amber-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
            </div>
        </fieldset>

        <button type="submit" class="rounded-lg bg-orange-600 hover:bg-orange-700 text-white font-semibold px-5 py-2.5 text-sm">Simpan Pengaturan</button>
    </form>
</div>
@endsection
