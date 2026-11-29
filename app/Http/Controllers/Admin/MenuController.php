<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MenuController extends Controller
{
    /**
     * Aturan validasi form menu.
     */
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'description' => 'required|string|max:1000',
            'price' => 'required|integer|min:0',
            'old_price' => 'nullable|integer|min:0',
            'unit' => 'required|string|max:20',
            'category' => 'required|in:Rebus,Goreng,Pelengkap',
            'badge' => 'nullable|in:Best Seller,Promo,Baru',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'sometimes|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ];
    }

    private function messages(): array
    {
        return [
            'name.required' => 'Nama menu wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'price.integer' => 'Harga harus berupa angka.',
            'unit.required' => 'Satuan wajib diisi.',
            'category.required' => 'Kategori wajib dipilih.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    public function index(): View
    {
        $items = MenuItem::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.menu.index', compact('items'));
    }

    public function create(): View
    {
        $categories = ['Rebus', 'Goreng', 'Pelengkap'];
        $badges = ['Best Seller', 'Promo', 'Baru'];

        return view('admin.menu.create', compact('categories', 'badges'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(), $this->messages());

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menu', 'public');
        }

        MenuItem::create($data);

        return redirect()
            ->route('admin.menu.index')
            ->with('success', 'Menu "'.$data['name'].'" berhasil ditambahkan.');
    }

    public function edit(MenuItem $menu): View
    {
        $categories = ['Rebus', 'Goreng', 'Pelengkap'];
        $badges = ['Best Seller', 'Promo', 'Baru'];

        return view('admin.menu.edit', compact('menu', 'categories', 'badges'));
    }

    public function update(Request $request, MenuItem $menu): RedirectResponse
    {
        $data = $request->validate($this->rules(), $this->messages());

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika tersimpan lokal (bukan URL eksternal).
            if ($menu->image && ! str_starts_with($menu->image, 'http')) {
                Storage::disk('public')->delete($menu->image);
            }
            $data['image'] = $request->file('image')->store('menu', 'public');
        }

        $menu->update($data);

        return redirect()
            ->route('admin.menu.index')
            ->with('success', 'Menu "'.$menu->name.'" berhasil diperbarui.');
    }

    public function destroy(MenuItem $menu): RedirectResponse
    {
        if ($menu->image && ! str_starts_with($menu->image, 'http')) {
            Storage::disk('public')->delete($menu->image);
        }

        $name = $menu->name;
        $menu->delete();

        return redirect()
            ->route('admin.menu.index')
            ->with('success', 'Menu "'.$name.'" berhasil dihapus.');
    }
}
