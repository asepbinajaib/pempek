<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Key pengaturan yang bisa diubah admin.
     */
    private const KEYS = [
        'site_name',
        'hero_tagline',
        'wa_number',
        'phone_display',
        'address',
        'hours',
        'maps_url',
        'promo_title',
        'promo_text',
        'instagram_url',
        'facebook_url',
        'tiktok_url',
    ];

    public function edit(): View
    {
        $settings = Setting::query()->pluck('value', 'key');

        return view('admin.pengaturan', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'site_name' => 'required|string|max:100',
            'hero_tagline' => 'required|string|max:150',
            'wa_number' => 'required|string|max:20',
            'phone_display' => 'required|string|max:30',
            'address' => 'required|string|max:255',
            'hours' => 'required|string|max:100',
            'maps_url' => 'nullable|string|max:500',
            'promo_title' => 'nullable|string|max:150',
            'promo_text' => 'nullable|string|max:500',
            'instagram_url' => 'nullable|string|max:255',
            'facebook_url' => 'nullable|string|max:255',
            'tiktok_url' => 'nullable|string|max:255',
        ], [
            'wa_number.required' => 'Nomor WhatsApp wajib diisi (format: 62xxx).',
            'phone_display.required' => 'Nomor telepon (tampilan) wajib diisi.',
        ]);

        foreach (self::KEYS as $key) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $data[$key] ?? '']
            );
        }

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }
}
