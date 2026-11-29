<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Halaman utama website Pempek MADE.
     */
    public function index()
    {
        $menu = MenuItem::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $testimonials = Testimonial::where('is_visible', true)
            ->latest()
            ->get();

        $faqs = Faq::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $settings = Setting::query()->pluck('value', 'key');

        return view('home', compact('menu', 'testimonials', 'faqs', 'settings'));
    }

    /**
     * Simpan pesanan yang dikirim dari keranjang, lalu pesanan
     * bisa dipantau admin di panel.
     */
    public function storeOrder(Request $request): JsonResponse
    {
        $data = $request->validate([
            'customer_name' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:255',
            'note' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer|exists:menu_items,id',
            'items.*.qty' => 'required|integer|min:1|max:99',
        ]);

        // Harga dihitung ulang di server agar tidak bisa dimanipulasi dari sisi client.
        $total = 0;
        $lineItems = [];

        foreach ($data['items'] as $row) {
            $menu = MenuItem::findOrFail($row['id']);
            $subtotal = $menu->price * $row['qty'];
            $total += $subtotal;

            $lineItems[] = [
                'name' => $menu->name,
                'qty' => (int) $row['qty'],
                'unit' => $menu->unit,
                'price' => $menu->price,
                'subtotal' => $subtotal,
            ];
        }

        $order = Order::create([
            'customer_name' => $data['customer_name'] ?? null,
            'address' => $data['address'] ?? null,
            'note' => $data['note'] ?? null,
            'items' => $lineItems,
            'total' => $total,
            'status' => 'baru',
        ]);

        return response()->json([
            'ok' => true,
            'order_id' => $order->id,
        ]);
    }
}
