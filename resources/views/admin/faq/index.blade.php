@extends('layouts.admin')

@section('title', 'FAQ')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold">FAQ (Tanya Jawab)</h1>
        <p class="text-sm text-stone-500">Pertanyaan yang tampil di bagian FAQ website.</p>
    </div>
    <a href="{{ route('admin.faq.create') }}" class="rounded-lg bg-orange-600 hover:bg-orange-700 text-white font-semibold px-4 py-2.5 text-sm">+ Tambah FAQ</a>
</div>

<div class="bg-white rounded-2xl border border-amber-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-stone-50 text-stone-500 text-left">
                <tr>
                    <th class="px-4 py-3 font-semibold w-16">Urutan</th>
                    <th class="px-4 py-3 font-semibold">Pertanyaan</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-amber-50">
                @forelse($faqs as $f)
                <tr>
                    <td class="px-4 py-3 text-stone-400">{{ $f->sort_order }}</td>
                    <td class="px-4 py-3 font-semibold max-w-lg">{{ $f->question }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $f->is_active ? 'bg-green-100 text-green-800' : 'bg-stone-100 text-stone-500' }}">{{ $f->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('admin.faq.edit', $f) }}" class="inline-block px-3 py-1.5 rounded-lg bg-amber-100 text-amber-800 hover:bg-amber-200 font-semibold">Edit</a>
                        <form method="POST" action="{{ route('admin.faq.destroy', $f) }}" class="inline-block ml-1" onsubmit="return confirm('Hapus FAQ ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-100 text-rose-700 hover:bg-rose-200 font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-4 py-10 text-center text-stone-400">Belum ada FAQ.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
