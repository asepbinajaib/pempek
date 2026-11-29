<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1C1917">
    <title>@yield('title') | Admin - Pempek MADE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ivory: {50:'#FFFDFA',100:'#FAF7F2',200:'#F4EEE4',300:'#E8DFD1',400:'#D8CBB8'},
                        ink:   {900:'#1C1917',800:'#292524',700:'#44403C',600:'#57534E',500:'#78716C'},
                        terra: {50:'#FBF1EC',100:'#F5E0D6',200:'#E7C2AF',300:'#D2997C',400:'#B96A46',500:'#9A3412',600:'#8C2D19',700:'#7C2D12',800:'#652210'},
                        // Palet bawaan dipetakan ulang ke warna jenama, supaya halaman dalam
                        // (tabel & form) ikut sewarna tanpa perlu diedit satu per satu.
                        orange: {50:'#FBF1EC',100:'#F5E0D6',200:'#E7C2AF',300:'#D2997C',400:'#B96A46',500:'#9A3412',600:'#8C2D19',700:'#7C2D12',800:'#652210',900:'#4A1A0C',950:'#2E1008'},
                        amber:  {50:'#FAF7F2',100:'#F4EEE4',200:'#E8DFD1',300:'#D8CBB8',400:'#C4B39E',500:'#A9906F',600:'#8C7256',700:'#6F5A44',800:'#54432F',900:'#3B2E20',950:'#211A12'}
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"','ui-sans-serif','system-ui','sans-serif']
                    }
                }
            }
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="flex min-h-screen bg-ivory-100 font-sans text-ink-900 antialiased selection:bg-terra-600 selection:text-ivory-50">

    @php
        $navItems = [
            ['admin.dashboard', 'Dashboard', '<rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/>'],
            ['admin.menu.index', 'Kelola Menu', '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="4.25"/>'],
            ['admin.testimoni.index', 'Testimoni', '<path stroke-linejoin="round" d="M12 3.5l2.6 5.4 5.9.8-4.3 4.1 1.1 5.9L12 16.8l-5.3 2.9 1.1-5.9L3.5 9.7l5.9-.8L12 3.5Z"/>'],
            ['admin.faq.index', 'FAQ', '<circle cx="12" cy="12" r="8.5"/><path stroke-linecap="round" d="M9.7 9.4a2.4 2.4 0 1 1 3.3 2.2c-.6.3-.9.8-.9 1.4v.4"/><path stroke-linecap="round" d="M12 16.6h.01"/>'],
            ['admin.pesanan.index', 'Pesanan Masuk', '<path stroke-linejoin="round" d="M12 3.5 20 7.5v9L12 20.5 4 16.5v-9L12 3.5Z"/><path stroke-linejoin="round" d="M4 7.5l8 4 8-4"/><path d="M12 11.5v9"/>'],
            ['admin.settings.edit', 'Pengaturan', '<path stroke-linecap="round" d="M4 7h9M17 7h3M4 12h3M11 12h9M4 17h9M17 17h3"/><circle cx="15" cy="7" r="2"/><circle cx="9" cy="12" r="2"/><circle cx="15" cy="17" r="2"/>'],
        ];
    @endphp

    <!-- ===== SIDEBAR (desktop) ===== -->
    <aside class="fixed inset-y-0 left-0 hidden w-56 shrink-0 flex-col border-r border-white/10 bg-ink-900 text-stone-400 md:flex">
        <div class="flex h-16 items-center gap-3 border-b border-white/10 px-5">
            <span class="grid h-8 w-8 place-items-center border border-terra-400/40 text-[11px] font-bold tracking-tight text-terra-300">MD</span>
            <span class="leading-tight">
                <span class="block text-[13px] font-semibold text-ivory-100">Admin MADE</span>
                <span class="block text-[10px] uppercase tracking-[0.18em] text-stone-500">Panel pengelola</span>
            </span>
        </div>
        <nav class="flex-1 space-y-0.5 overflow-y-auto p-3 text-[13px]" aria-label="Menu admin">
            @foreach($navItems as $item)
            @php $active = request()->routeIs($item[0]) || ($item[0] === 'admin.dashboard' && request()->is('admin') && !request()->is('admin/*')); @endphp
            <a href="{{ route($item[0]) }}"
               class="flex items-center gap-3 rounded-md px-3 py-2.5 transition-colors {{ $active ? 'bg-terra-600 font-semibold text-ivory-50' : 'text-stone-400 hover:bg-white/5 hover:text-ivory-100' }}">
                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">{!! $item[2] !!}</svg>
                {{ $item[1] }}
            </a>
            @endforeach
        </nav>
        <div class="space-y-0.5 border-t border-white/10 p-3 text-[13px]">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 rounded-md px-3 py-2.5 text-stone-400 transition-colors hover:bg-white/5 hover:text-ivory-100">
                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"/><path d="M3.5 12h17"/><path stroke-linejoin="round" d="M12 3.5c2.2 2.4 3.3 5.3 3.3 8.5S14.2 18.1 12 20.5c-2.2-2.4-3.3-5.3-3.3-8.5S9.8 5.9 12 3.5Z"/></svg>
                Lihat Website
            </a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-md px-3 py-2.5 text-left text-stone-400 transition-colors hover:bg-white/5 hover:text-ivory-100">
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 8V5.5a2 2 0 0 0-2-2H6.5a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2H13a2 2 0 0 0 2-2V16"/><path stroke-linecap="round" stroke-linejoin="round" d="M18.5 12H9M15.5 8.5 19 12l-3.5 3.5"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- ===== KONTEN ===== -->
    <div class="flex min-h-screen flex-1 flex-col md:ml-56">
        <!-- Topbar mobile -->
        <header class="flex h-16 items-center justify-between border-b border-white/10 bg-ink-900 px-4 text-ivory-100 md:hidden">
            <span class="flex items-center gap-3">
                <span class="grid h-8 w-8 place-items-center border border-terra-400/40 text-[11px] font-bold text-terra-300">MD</span>
                <span class="text-[13px] font-semibold">Admin Pempek MADE</span>
            </span>
            <button type="button" onclick="document.getElementById('admin-sidebar').classList.toggle('hidden')"
                    class="inline-flex items-center gap-2 rounded-md border border-white/20 px-3 py-1.5 text-[13px] font-medium transition-colors hover:bg-white/10">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                Menu
            </button>
        </header>

        <!-- Sidebar mobile (dropdown) -->
        <div id="admin-sidebar" class="fixed inset-x-0 top-16 z-40 hidden space-y-0.5 bg-ink-900 px-4 pb-4 text-[13px] md:hidden">
            @foreach($navItems as $item)
            <a href="{{ route($item[0]) }}" class="flex items-center gap-3 rounded-md px-3 py-2.5 text-stone-400 transition-colors hover:bg-white/5 hover:text-ivory-100">
                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">{!! $item[2] !!}</svg>
                {{ $item[1] }}
            </a>
            @endforeach
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-md px-3 py-2.5 text-left text-stone-400 transition-colors hover:bg-white/5 hover:text-ivory-100">
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 8V5.5a2 2 0 0 0-2-2H6.5a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2H13a2 2 0 0 0 2-2V16"/><path stroke-linecap="round" stroke-linejoin="round" d="M18.5 12H9M15.5 8.5 19 12l-3.5 3.5"/></svg>
                    Keluar
                </button>
            </form>
        </div>

        <main class="flex-1 p-4 lg:p-8">
            <!-- Flash messages -->
            @if(session('success'))
            <div class="mb-4 flex items-start gap-3 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-[13px] text-green-800">
                <svg class="mt-px h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 6 9 17l-5-5"/></svg>
                <span>{{ session('success') }}</span>
            </div>
            @endif
            @if(session('error'))
            <div class="mb-4 flex items-start gap-3 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-[13px] text-rose-800">
                <svg class="mt-px h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"/><path stroke-linecap="round" d="M12 8v5M12 16h.01"/></svg>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            @yield('content')
        </main>

        <footer class="border-t border-stone-200/80 bg-ivory-50 px-8 py-4 text-[11px] tracking-wide text-stone-500">
            &copy; {{ date('Y') }} Pempek MADE &middot; Panel Admin
        </footer>
    </div>
</body>
</html>