<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Daftar semua pesanan yang masuk (hasil checkout WA dari website).
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $orders = Order::when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.pesanan.index', compact('orders', 'status'));
    }

    /**
     * Ubah status pesanan: baru -> diproses -> selesai.
     */
    public function update(Request $request, Order $pesanan): RedirectResponse
    {
        $data = $request->validate([
            'status' => 'required|in:baru,diproses,selesai',
        ]);

        $pesanan->update($data);

        return back()->with('success', 'Status pesanan #'.$pesanan->id.' diperbarui.');
    }

    public function destroy(Order $pesanan): RedirectResponse
    {
        $pesanan->delete();

        return back()->with('success', 'Pesanan #'.$pesanan->id.' dihapus.');
    }
}
