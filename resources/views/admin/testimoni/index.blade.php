@extends('layouts.admin')

@section('title', 'Testimoni')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold">Testimoni Pelanggan</h1>
        <p class="text-sm text-stone-500">Kelola ulasan yang tampil di website.</p>
    </div>
    <a href="{{ route('admin.testimoni.create') }}" class="rounded-lg bg-orange-600 hover:bg-orange-700 text-white font-semibold px-4 py-2.5 text-sm">+ Tambah Testimoni</a>
</div>

<div class="bg-white rounded-2xl border border-amber-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-stone-50 text-stone-500 text-left">
                <tr>
                    <th class="px-4 py-3 font-semibold">Nama</th>
                    <th class="px-4 py-3 font-semibold">Asal</th>
                    <th class="px-4 py-3 font-semibold">Rating</th>
                    <th class="px-4 py-3 font-semibold">Isi</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-amber-50">
                @forelse($testimonials as $t)
                <tr>
                    <td class="px-4 py-3 font-semibold">{{ $t->name }}</td>
                    <td class="px-4 py-3 text-stone-500">{{ $t->place ?: '-' }}</td>
                    <td class="px-4 py-3">{{ str_repeat('⭐', $t->rating) }}</td>
                    <td class="px-4 py-3 text-stone-500 max-w-xs truncate">{{ $t->text }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $t->is_visible ? 'bg-green-100 text-green-800' : 'bg-stone-100 text-stone-500' }}">{{ $t->is_visible ? 'Tampil' : 'Sembunyi' }}</span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('admin.testimoni.edit', $t) }}" class="inline-block px-3 py-1.5 rounded-lg bg-amber-100 text-amber-800 hover:bg-amber-200 font-semibold">Edit</a>
                        <form method="POST" action="{{ route('admin.testimoni.destroy', $t) }}" class="inline-block ml-1" onsubmit="return confirm('Hapus testimoni {{ $t->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-100 text-rose-700 hover:bg-rose-200 font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-10 text-center text-stone-400">Belum ada testimoni.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
