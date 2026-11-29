@extends('layouts.admin')

@section('title', 'Kelola Menu')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold">Kelola Menu</h1>
        <p class="text-sm text-stone-500">Tambah, ubah, atau hapus menu yang tampil di website.</p>
    </div>
    <a href="{{ route('admin.menu.create') }}" class="rounded-lg bg-orange-600 hover:bg-orange-700 text-white font-semibold px-4 py-2.5 text-sm transition-colors">+ Tambah Menu</a>
</div>

<div class="bg-white rounded-2xl border border-amber-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-stone-50 text-stone-500 text-left">
                <tr>
                    <th class="px-4 py-3 font-semibold">Gambar</th>
                    <th class="px-4 py-3 font-semibold">Nama</th>
                    <th class="px-4 py-3 font-semibold">Kategori</th>
                    <th class="px-4 py-3 font-semibold">Harga</th>
                    <th class="px-4 py-3 font-semibold">Badge</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-amber-50">
                @forelse($items as $m)
                <tr>
                    <td class="px-4 py-3">
                        @if($m->image_url)
                        <img src="{{ $m->image_url }}" alt="{{ $m->name }}" class="w-14 h-14 rounded-lg object-cover border border-amber-100">
                        @else
                        <div class="w-14 h-14 rounded-lg bg-amber-50 grid place-items-center text-xl">🍽️</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-semibold">{{ $m->name }}</td>
                    <td class="px-4 py-3">{{ $m->category }}</td>
                    <td class="px-4 py-3 font-semibold text-orange-700">Rp {{ number_format($m->price, 0, ',', '.') }} <span class="text-xs text-stone-400">/ {{ $m->unit }}</span></td>
                    <td class="px-4 py-3">{{ $m->badge ? '✅ '.$m->badge : '-' }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $m->is_active ? 'bg-green-100 text-green-800' : 'bg-stone-100 text-stone-500' }}">{{ $m->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('admin.menu.edit', $m) }}" class="inline-block px-3 py-1.5 rounded-lg bg-amber-100 text-amber-800 hover:bg-amber-200 font-semibold">Edit</a>
                        <form method="POST" action="{{ route('admin.menu.destroy', $m) }}" class="inline-block ml-1" onsubmit="return confirm('Hapus menu {{ $m->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-100 text-rose-700 hover:bg-rose-200 font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-10 text-center text-stone-400">Belum ada menu. Klik "Tambah Menu" untuk memulai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
