@extends('layouts.admin')

@section('title', 'Pesanan Masuk')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">Pesanan Masuk</h1>
    <p class="text-sm text-stone-500">Setiap checkout via WhatsApp dari website tercatat otomatis di sini.</p>
</div>

<div class="mb-4 flex gap-2 text-sm">
    @foreach([null => 'Semua', 'baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai'] as $key => $label)
    <a href="{{ $key ? route('admin.pesanan.index', ['status' => $key]) : route('admin.pesanan.index') }}"
       class="px-3 py-1.5 rounded-full font-semibold border {{ ($status ?? null) === $key ? 'bg-orange-600 text-white border-orange-600' : 'bg-white text-stone-600 border-amber-200 hover:bg-amber-50' }}">
        {{ $label }}
    </a>
    @endforeach
</div>

<div class="bg-white rounded-2xl border border-amber-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-stone-50 text-stone-500 text-left">
                <tr>
                    <th class="px-4 py-3 font-semibold">ID</th>
                    <th class="px-4 py-3 font-semibold">Nama</th>
                    <th class="px-4 py-3 font-semibold">Rincian Pesanan</th>
                    <th class="px-4 py-3 font-semibold">Total</th>
                    <th class="px-4 py-3 font-semibold">Waktu</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-amber-50">
                @forelse($orders as $o)
                <tr>
                    <td class="px-4 py-3 font-mono">#{{ $o->id }}</td>
                    <td class="px-4 py-3">
                        <p class="font-semibold">{{ $o->customer_name ?: '-' }}</p>
                        @if($o->address)
                        <p class="text-xs text-stone-400">{{ $o->address }}</p>
                        @endif
                        @if($o->note)
                        <p class="text-xs text-stone-400 mt-0.5">📝 {{ $o->note }}</p>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <ul class="text-xs text-stone-600 space-y-0.5">
                            @foreach($o->items ?? [] as $item)
                            <li>{{ $item['name'] }} x{{ $item['qty'] }} = Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="px-4 py-3 font-bold text-orange-700 whitespace-nowrap">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-xs text-stone-400 whitespace-nowrap">{{ $o->created_at->translatedFormat('d M Y, H:i') }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $o->status === 'baru' ? 'bg-amber-100 text-amber-800' : ($o->status === 'diproses' ? 'bg-sky-100 text-sky-800' : 'bg-green-100 text-green-800') }}">{{ $o->status_label }}</span>
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        @if($o->status === 'baru')
                        <form method="POST" action="{{ route('admin.pesanan.update', $o) }}" class="inline-block">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="diproses">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-sky-100 text-sky-800 hover:bg-sky-200 font-semibold">Proses</button>
                        </form>
                        @endif
                        @if($o->status !== 'selesai')
                        <form method="POST" action="{{ route('admin.pesanan.update', $o) }}" class="inline-block">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="selesai">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-green-100 text-green-800 hover:bg-green-200 font-semibold">Selesai</button>
                        </form>
                        @endif
                        <form method="POST" action="{{ route('admin.pesanan.destroy', $o) }}" class="inline-block ml-1" onsubmit="return confirm('Hapus pesanan #{{ $o->id }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-100 text-rose-700 hover:bg-rose-200 font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-10 text-center text-stone-400">Belum ada pesanan {{ $status ? '"'.$status.'"' : 'masuk' }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($orders->hasPages())
<div class="mt-4">{{ $orders->links() }}</div>
@endif
@endsection
