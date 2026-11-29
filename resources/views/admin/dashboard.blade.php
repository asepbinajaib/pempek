@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">Dashboard</h1>
    <p class="text-sm text-stone-500">Ringkasan aktivitas website Pempek MADE.</p>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @php
        $cards = [
            ['🍽️', $stats['menu'], 'Total Menu', '('.$stats['menu_active'].' aktif)'],
            ['⭐', $stats['testimonials'], 'Testimoni', 'terpublikasi'],
            ['❓', $stats['faqs'], 'FAQ', 'aktif'],
            ['📦', $stats['orders_new'], 'Pesanan Baru', $stats['orders_total'].' total'],
        ];
    @endphp
    @foreach($cards as $c)
    <div class="bg-white rounded-2xl border border-amber-100 p-5">
        <div class="text-2xl mb-2">{{ $c[0] }}</div>
        <p class="text-3xl font-extrabold text-orange-600">{{ $c[1] }}</p>
        <p class="text-sm font-semibold text-stone-700 mt-1">{{ $c[2] }}</p>
        <p class="text-xs text-stone-400">{{ $c[3] }}</p>
    </div>
    @endforeach
</div>

<div class="bg-white rounded-2xl border border-amber-100 overflow-hidden">
    <div class="px-5 py-4 border-b border-amber-100 flex items-center justify-between">
        <h2 class="font-bold">5 Pesanan Terbaru</h2>
        <a href="{{ route('admin.pesanan.index') }}" class="text-sm font-semibold text-orange-700 hover:text-orange-800">Lihat semua &rarr;</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-stone-50 text-stone-500 text-left">
                <tr>
                    <th class="px-5 py-3 font-semibold">ID</th>
                    <th class="px-5 py-3 font-semibold">Nama</th>
                    <th class="px-5 py-3 font-semibold">Item</th>
                    <th class="px-5 py-3 font-semibold">Total</th>
                    <th class="px-5 py-3 font-semibold">Status</th>
                    <th class="px-5 py-3 font-semibold">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-amber-50">
                @forelse($recentOrders as $o)
                <tr>
                    <td class="px-5 py-3 font-mono">#{{ $o->id }}</td>
                    <td class="px-5 py-3">{{ $o->customer_name ?: '-' }}</td>
                    <td class="px-5 py-3 text-stone-500">{{ count($o->items ?? []) }} item</td>
                    <td class="px-5 py-3 font-semibold">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $o->status === 'baru' ? 'bg-amber-100 text-amber-800' : ($o->status === 'diproses' ? 'bg-sky-100 text-sky-800' : 'bg-green-100 text-green-800') }}">{{ $o->status_label }}</span>
                    </td>
                    <td class="px-5 py-3 text-stone-400 text-xs">{{ $o->created_at->translatedFormat('d M Y, H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-8 text-center text-stone-400">Belum ada pesanan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
