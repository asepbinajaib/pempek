<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#FAF7F2">
    <meta name="description" content="Pempek MADE - Pempek asli dari Talang Belido, Jambi. Pesan antar cepat via WhatsApp.">
    <title>@yield('title', 'Pempek MADE') - Pempek Asli dari Talang Belido, Jambi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ivory: {50:'#FFFDFA',100:'#FAF7F2',200:'#F4EEE4',300:'#E8DFD1',400:'#D8CBB8'},
                        ink:   {900:'#1C1917',800:'#292524',700:'#44403C',600:'#57534E',500:'#78716C'},
                        terra: {50:'#FBF1EC',100:'#F5E0D6',200:'#E7C2AF',300:'#D2997C',400:'#B96A46',500:'#9A3412',600:'#8C2D19',700:'#7C2D12',800:'#652210'}
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"','ui-sans-serif','system-ui','sans-serif'],
                        display: ['Fraunces','ui-serif','Georgia','serif']
                    }
                }
            }
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400..700;1,9..144,400..700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="flex min-h-screen flex-col bg-ivory-100 font-sans text-ink-900 antialiased selection:bg-terra-600 selection:text-ivory-50">
    <!-- ===== NAVBAR ===== -->
    <header class="sticky top-0 z-40 border-b border-stone-200/80 bg-ivory-100/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-6 px-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="grid h-9 w-9 place-items-center border border-terra-600/35 font-display text-[13px] font-semibold tracking-tight text-terra-600">MD</span>
                <span class="font-display text-lg font-medium tracking-tight text-ink-900">{{ $settings['site_name'] ?? 'Pempek MADE' }}</span>
            </a>
            <nav class="hidden items-center gap-7 lg:flex" aria-label="Navigasi utama">
                <a href="#menu" class="text-[13px] font-medium text-ink-700 transition-colors hover:text-terra-600">Menu</a>
                <a href="#tentang" class="text-[13px] font-medium text-ink-700 transition-colors hover:text-terra-600">Tentang</a>
                <a href="#galeri" class="text-[13px] font-medium text-ink-700 transition-colors hover:text-terra-600">Galeri</a>
                <a href="#testimoni" class="text-[13px] font-medium text-ink-700 transition-colors hover:text-terra-600">Testimoni</a>
                <a href="#faq" class="text-[13px] font-medium text-ink-700 transition-colors hover:text-terra-600">FAQ</a>
                <a href="#kontak" class="text-[13px] font-medium text-ink-700 transition-colors hover:text-terra-600">Kontak</a>
            </nav>
            <div class="flex items-center gap-2">
                <button type="button" onclick="openCart()" aria-label="Buka keranjang belanja"
                    class="relative inline-flex items-center gap-2 rounded-md border border-stone-300 px-3 py-2 text-[13px] font-medium text-ink-800 transition-colors hover:border-stone-400 hover:bg-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12l1 13H5L6 7Zm3 0V6a3 3 0 1 1 6 0v1"/></svg>
                    <span class="hidden sm:inline">Keranjang</span>
                    <span id="cart-badge" class="hidden absolute -right-1.5 -top-1.5 grid h-5 min-w-5 place-items-center rounded-full bg-terra-600 px-1 text-[10px] font-semibold tabular-nums text-ivory-50">0</span>
                </button>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <!-- ===== FOOTER ===== -->
    <footer class="mt-auto bg-ink-900 text-stone-400">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-14 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <p class="flex items-center gap-3">
                    <span class="grid h-8 w-8 place-items-center border border-terra-400/40 font-display text-[11px] font-semibold text-terra-300">MD</span>
                    <span class="font-display text-lg font-medium text-ivory-100">{{ $settings['site_name'] ?? 'Pempek MADE' }}</span>
                </p>
                <p class="mt-4 max-w-xs text-[13px] leading-relaxed">Pempek asli dari Talang Belido, Jambi. Resep turun temurun, cuko legendaris, dan layanan antar cepat.</p>
                <div class="mt-5 flex gap-2">
                    @if(!empty($settings['instagram_url']))
                    <a href="{{ $settings['instagram_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="grid h-9 w-9 place-items-center rounded-md border border-white/15 text-stone-300 transition-colors hover:border-terra-400 hover:text-terra-300">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="17" height="17" rx="4.5"/><circle cx="12" cy="12" r="3.8"/><path stroke-linecap="round" d="M16.8 7.2h.01"/></svg>
                    </a>
                    @endif
                    @if(!empty($settings['facebook_url']))
                    <a href="{{ $settings['facebook_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="grid h-9 w-9 place-items-center rounded-md border border-white/15 text-stone-300 transition-colors hover:border-terra-400 hover:text-terra-300">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.5 8.5h2V5.5h-2.5A3.5 3.5 0 0 0 10.5 9v2H8v3h2.5v7h3v-7h2.3l.4-3h-2.7V9.2c0-.5.3-.7 1-.7Z"/></svg>
                    </a>
                    @endif
                    @if(!empty($settings['tiktok_url']))
                    <a href="{{ $settings['tiktok_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="TikTok" class="grid h-9 w-9 place-items-center rounded-md border border-white/15 text-stone-300 transition-colors hover:border-terra-400 hover:text-terra-300">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 4v9.5a3.5 3.5 0 1 1-3-3.46M15 4c.4 2 1.8 3.3 4 3.5"/></svg>
                    </a>
                    @endif
                </div>
            </div>
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-stone-500">Navigasi</p>
                <ul class="mt-4 space-y-2.5 text-[13px]">
                    <li><a href="#menu" class="transition-colors hover:text-terra-300">Menu</a></li>
                    <li><a href="#tentang" class="transition-colors hover:text-terra-300">Tentang Kami</a></li>
                    <li><a href="#galeri" class="transition-colors hover:text-terra-300">Galeri</a></li>
                    <li><a href="#testimoni" class="transition-colors hover:text-terra-300">Testimoni</a></li>
                    <li><a href="#faq" class="transition-colors hover:text-terra-300">FAQ</a></li>
                </ul>
            </div>
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-stone-500">Kontak</p>
                <ul class="mt-4 space-y-2.5 text-[13px]">
                    <li class="tabular-nums">{{ $settings['phone_display'] ?? '0853-1145-1127' }}</li>
                    <li>{{ $settings['address'] ?? '-' }}</li>
                    <li>{{ $settings['hours'] ?? '-' }}</li>
                </ul>
            </div>
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-stone-500">Jam Operasional</p>
                <ul class="mt-4 space-y-2.5 text-[13px]">
                    <li class="flex justify-between gap-4 border-b border-white/10 pb-2.5"><span>Senin - Sabtu</span><span class="tabular-nums">08.00 - 20.00</span></li>
                    <li class="flex justify-between gap-4"><span>Minggu</span><span class="tabular-nums">08.00 - 20.00</span></li>
                </ul>
                @if(!empty($settings['maps_url']))
                <a href="{{ $settings['maps_url'] }}" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex items-center gap-1.5 text-[13px] font-medium text-terra-300 transition-colors hover:text-terra-200">
                    Lokasi di Google Maps
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
                @endif
            </div>
        </div>
        <div class="border-t border-white/10 py-5">
            <p class="mx-auto max-w-6xl px-4 text-[11px] tracking-wide text-stone-500">
                &copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'Pempek MADE' }} &middot; {{ $settings['address'] ?? 'Jambi' }}. Semua hak dilindungi.
            </p>
        </div>
    </footer>

    <!-- Tombol WhatsApp mengambang (mobile) -->
    <a href="https://wa.me/{{ $settings['wa_number'] ?? '6285311451127' }}?text={{ rawurlencode('Halo Pempek MADE! Saya mau pesan pempek.') }}"
       target="_blank" rel="noopener noreferrer" aria-label="Pesan via WhatsApp"
       class="fixed bottom-5 right-5 z-40 grid h-14 w-14 place-items-center rounded-full bg-terra-600 text-ivory-50 shadow-lg shadow-ink-900/25 transition-colors hover:bg-terra-700 active:scale-95 lg:hidden">
        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5.1-1.3A10 10 0 1 0 12 2Zm5.2 14.2c-.2.6-1.2 1.2-1.7 1.2-.4.1-1 .1-1.6-.1-.4-.1-.9-.3-1.5-.5-2.6-1.1-4.3-3.7-4.4-3.9-.1-.2-1.1-1.5-1.1-2.8s.7-2 .9-2.2c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5s.7 1.8.8 1.9c.1.1.1.3 0 .5-.3.6-.7.9-.5 1.2.7 1.2 1.6 2 2.7 2.6.3.2.5.1.7-.1.2-.2.8-.9 1-1.2.2-.3.4-.2.7-.1.3.1 1.7.8 2 1s.5.3.6.5c0 .1 0 .7-.1 1.1Z"/></svg>
    </a>

    @yield('scripts')
</body>
</html>