<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#FAF7F2">
    <title>Login Admin | Pempek MADE</title>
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
<body class="grid min-h-screen place-items-center bg-ivory-100 px-4 py-10 font-sans text-ink-900 antialiased selection:bg-terra-600 selection:text-ivory-50">

    <div class="w-full max-w-4xl overflow-hidden rounded-lg border border-stone-200/80 bg-ivory-50">
        <div class="grid lg:grid-cols-[0.95fr_1.05fr]">

            <!-- ===== PANEL JENAMA ===== -->
            <div class="hidden flex-col justify-between border-r border-white/10 bg-ink-900 p-8 lg:flex">
                <div>
                    <span class="flex items-center gap-3">
                        <span class="grid h-9 w-9 place-items-center border border-terra-400/40 text-[12px] font-bold tracking-tight text-terra-300">MD</span>
                        <span class="text-[15px] font-semibold text-ivory-100">Pempek MADE</span>
                    </span>
                    <p class="mt-8 text-[11px] font-semibold uppercase tracking-[0.22em] text-terra-300">Panel Admin</p>
                    <h1 class="mt-3 text-2xl font-semibold leading-snug text-ivory-100">Kelola website Pempek MADE dari satu tempat.</h1>
                    <p class="mt-4 text-[13px] leading-relaxed text-stone-400">
                        Semua isi halaman depan &mdash; menu, harga, testimoni, FAQ, sampai pesanan yang masuk &mdash; bisa diubah di sini tanpa menyentuh kode.
                    </p>
                </div>
                <ul class="mt-10 space-y-3 border-t border-white/10 pt-6 text-[13px] text-stone-400">
                    <li class="flex items-start gap-3">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-terra-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 6 9 17l-5-5"/></svg>
                        Atur menu, harga, satuan, dan foto
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-terra-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 6 9 17l-5-5"/></svg>
                        Pantau pesanan yang masuk dari WhatsApp
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-terra-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 6 9 17l-5-5"/></svg>
                        Ubah nomor WA, alamat, jam buka, dan promo
                    </li>
                </ul>
            </div>

            <!-- ===== FORM LOGIN ===== -->
            <div class="bg-white p-6 sm:p-10">
                <div class="flex items-center gap-3 lg:hidden">
                    <span class="grid h-9 w-9 place-items-center border border-terra-600/35 text-[12px] font-bold tracking-tight text-terra-600">MD</span>
                    <span class="text-[15px] font-semibold text-ink-900">Pempek MADE</span>
                </div>

                <p class="mt-6 text-[11px] font-semibold uppercase tracking-[0.22em] text-terra-600 lg:mt-0">Masuk</p>
                <h2 class="mt-2 text-xl font-semibold tracking-tight text-ink-900">Masuk ke panel admin</h2>
                <p class="mt-2 text-[13px] leading-relaxed text-stone-500">Gunakan email dan password admin yang terdaftar.</p>

                @if(session('success'))
                <div class="mt-6 flex items-start gap-3 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-[13px] text-green-800">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                <div class="mt-6 flex items-start gap-3 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-[13px] text-rose-800">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('admin.login.attempt') }}" class="mt-6 space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="text-[10px] font-semibold uppercase tracking-[0.15em] text-stone-500">Email admin</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                            placeholder="admin@pempekmade.test"
                            class="mt-1.5 w-full rounded-md border border-stone-300 bg-ivory-50 px-3 py-2.5 text-[13px] text-ink-900 placeholder:text-stone-400 focus:border-terra-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-terra-500/15">
                        @error('email') <p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password" class="text-[10px] font-semibold uppercase tracking-[0.15em] text-stone-500">Password</label>
                        <input id="password" name="password" type="password" required
                            placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;"
                            class="mt-1.5 w-full rounded-md border border-stone-300 bg-ivory-50 px-3 py-2.5 text-[13px] text-ink-900 placeholder:text-stone-400 focus:border-terra-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-terra-500/15">
                        @error('password') <p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="w-full rounded-md bg-terra-600 px-4 py-3 text-[13px] font-semibold text-ivory-50 transition-colors hover:bg-terra-700">
                        Masuk
                    </button>
                </form>

                <p class="mt-8 border-t border-stone-200/80 pt-5 text-[12px] text-stone-500">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-medium text-ink-700 transition-colors hover:text-terra-600">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5M11 6l-6 6 6 6"/></svg>
                        Kembali ke website
                    </a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>