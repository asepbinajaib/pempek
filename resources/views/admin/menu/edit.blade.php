@extends('layouts.admin')

@section('title', 'Edit Menu')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.menu.index') }}" class="text-sm text-stone-500 hover:text-orange-700">&larr; Kembali ke daftar menu</a>
    <h1 class="text-2xl font-bold mt-1">Edit Menu: {{ $menu->name }}</h1>
</div>

<div class="bg-white rounded-2xl border border-amber-100 p-6 max-w-2xl">
    <form method="POST" action="{{ route('admin.menu.update', $menu) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        @include('admin.menu._form')
        <div class="flex gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-orange-600 hover:bg-orange-700 text-white font-semibold px-5 py-2.5 text-sm">Perbarui Menu</button>
            <a href="{{ route('admin.menu.index') }}" class="rounded-lg border border-amber-200 px-5 py-2.5 text-sm font-semibold text-stone-600 hover:bg-amber-50">Batal</a>
        </div>
    </form>
</div>
@endsection
