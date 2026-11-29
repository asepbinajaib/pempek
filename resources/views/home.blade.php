@extends('layouts.app')

@section('content')

<!-- ===== HERO ===== -->
<section id="beranda" class="border-b border-stone-200/80">
    <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 py-14 lg:grid-cols-2 lg:gap-16 lg:py-24">
        <div>
            <p class="flex items-center gap-3 text-[11px] font-semibold uppercase tracking-[0.22em] text-terra-600">
                <span class="h-px w-8 bg-terra-600/40"></span>
                {{ $settings['hero_tagline'] ?? 'Asli Pempek dari Talang Belido' }}
            </p>

            <h1 class="mt-6 font-display text-[2.6rem] font-normal leading-[1.06] tracking-tight text-ink-900 sm:text-5xl lg:text-[3.6rem]">
                Pempek maknyus<br>
                <span class="italic text-terra-600">langsung dari</span><br>
                dapur MADE
            </h1>

            <p class="mt-6 max-w-md text-[15px] leading-relaxed text-stone-600">
                Diracik dengan resep turun temurun keluarga. Setiap gigitan membawa cita rasa Talang Belido yang autentik dan legit ke meja Anda.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="#menu" class="inline-flex items-center gap-2 rounded-md bg-terra-600 px-5 py-3 text-sm font-semibold text-ivory-50 transition-colors hover:bg-terra-700">
                    Lihat menu &amp; pesan
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
                <a href="https://wa.me/{{ $settings['wa_number'] ?? '6285311451127' }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 rounded-md border border-stone-300 px-5 py-3 text-sm font-semibold text-ink-800 transition-colors hover:border-stone-400 hover:bg-white">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5.1-1.3A10 10 0 1 0 12 2Zm5.2 14.2c-.2.6-1.2 1.2-1.7 1.2-.4.1-1 .1-1.6-.1-.4-.1-.9-.3-1.5-.5-2.6-1.1-4.3-3.7-4.4-3.9-.1-.2-1.1-1.5-1.1-2.8s.7-2 .9-2.2c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5s.7 1.8.8 1.9c.1.1.1.3 0 .5-.3.6-.7.9-.5 1.2.7 1.2 1.6 2 2.7 2.6.3.2.5.1.7-.1.2-.2.8-.9 1-1.2.2-.3.4-.2.7-.1.3.1 1.7.8 2 1s.5.3.6.5c0 .1 0 .7-.1 1.1Z"/></svg>
                    Chat WhatsApp
                </a>
            </div>

            <div class="mt-9 flex flex-wrap items-center gap-x-3 gap-y-2 border-t border-stone-200/80 pt-5 text-[13px] text-stone-600">
                <span class="flex items-center gap-0.5">
                    @foreach([1,2,3,4,5] as $i)
                        <svg class="h-3.5 w-3.5 {{ $i <= 4 ? 'fill-terra-600' : 'fill-stone-300' }}" viewBox="0 0 20 20"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8L1.5 7.7l5.9-.9L10 1.5z"/></svg>
                    @endforeach
                </span>
                <span class="font-semibold tabular-nums text-ink-800">4.5 / 5.0</span>
                <span>rating dari 100+ pelanggan puas</span>
            </div>
        </div>

        <div>
            <div class="overflow-hidden rounded-lg border border-stone-200/80 bg-ivory-200">
                <img src="https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/7e963129ca96.jpg" alt="Pempek MADE dengan kuah cuko khas"
                     class="aspect-[4/3] w-full object-cover">
            </div>
            <div class="mt-4 flex flex-wrap items-center justify-between gap-x-6 gap-y-2 border-t border-stone-200/80 pt-4">
                <p class="font-display text-[15px] italic text-ink-800">Dapur MADE &mdash; Sungai Gelam, Jambi</p>
                <p class="inline-flex items-center gap-2 text-[12px] font-semibold uppercase tracking-[0.15em] text-stone-500">
                    <svg class="h-4 w-4 text-terra-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5V12l3 2"/></svg>
                    Antar 30 menit
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ===== PENANDA BAHAN (strip tipis) ===== -->
<div class="border-b border-stone-200/80 bg-ivory-200/50">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-center gap-x-8 gap-y-2 px-4 py-4 text-[10px] font-semibold uppercase tracking-[0.22em] text-stone-600 sm:justify-between">
        <span>Ikan tenggiri segar</span>
        <span class="hidden h-3 w-px bg-stone-300 sm:block"></span>
        <span>Cuko gula aren</span>
        <span class="hidden h-3 w-px bg-stone-300 sm:block"></span>
        <span>Tanpa pengawet</span>
        <span class="hidden h-3 w-px bg-stone-300 sm:block"></span>
        <span>Dibuat setiap pagi</span>
    </div>
</div>

<!-- ===== STATS ===== -->
<section class="border-b border-stone-200/80">
    <div class="mx-auto grid max-w-6xl grid-cols-2 px-4 lg:grid-cols-4">
        <div class="border-stone-200/80 px-4 py-8 text-center lg:border-l lg:first:border-l-0">
            <p class="font-display text-3xl tabular-nums text-ink-900 lg:text-4xl">{{ $menu->count() }}+</p>
            <p class="mt-1.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-stone-500">Varian menu</p>
        </div>
        <div class="border-l border-stone-200/80 px-4 py-8 text-center lg:border-l">
            <p class="font-display text-3xl tabular-nums text-ink-900 lg:text-4xl">1</p>
            <p class="mt-1.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-stone-500">Tahun melayani</p>
        </div>
        <div class="border-stone-200/80 px-4 py-8 text-center lg:border-l">
            <p class="font-display text-3xl tabular-nums text-ink-900 lg:text-4xl">100+</p>
            <p class="mt-1.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-stone-500">Pelanggan puas</p>
        </div>
        <div class="border-l border-stone-200/80 px-4 py-8 text-center lg:border-l">
            <p class="font-display text-3xl tabular-nums text-ink-900 lg:text-4xl">30</p>
            <p class="mt-1.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-stone-500">Menit antar</p>
        </div>
    </div>
</section>

<!-- ===== KELEBIHAN ===== -->
<section class="mx-auto max-w-6xl px-4 py-16 lg:py-20">
    <div class="max-w-xl">
        <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-terra-600">Kenapa MADE</p>
        <h2 class="mt-3 font-display text-3xl font-normal tracking-tight text-ink-900 lg:text-4xl">Kenapa pilih Pempek MADE?</h2>
        <p class="mt-4 text-[15px] leading-relaxed text-stone-600">Kami percaya pempek yang enak lahir dari bahan terbaik dan resep yang dirawat dengan sungguh-sungguh.</p>
    </div>
    <div class="mt-12 grid gap-x-14 gap-y-10 sm:grid-cols-2">
        @foreach([
            ['01', 'Bahan Segar Pilihan', 'Bahan-bahan segar dipilih langsung dari petani dan nelayan lokal setiap harinya.'],
            ['02', 'Resep Khas Buatan Sendiri', 'Diolah dengan resep khas keluarga yang tidak akan ditemukan di tempat lain.'],
            ['03', 'Pesan Antar Cepat', 'Layanan pesan antar tersedia di daerah Anda, langsung via WhatsApp dalam 30 menit.'],
            ['04', 'Cuko Legendaris', 'Kuah cuko pedas-asam dari gula aren asli, direbus sendiri setiap pagi.'],
        ] as $f)
        <div class="border-t border-stone-200/80 pt-5">
            <div class="flex items-baseline gap-5">
                <span class="font-display text-sm tabular-nums text-terra-600">{{ $f[0] }}</span>
                <div>
                    <h3 class="font-display text-lg font-medium text-ink-900">{{ $f[1] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-stone-600">{{ $f[2] }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- ===== PROMO BANNER ===== -->
@if(!empty($settings['promo_title']))
<section class="mx-auto max-w-6xl px-4 pb-16 lg:pb-20">
    <div class="rounded-lg border border-terra-600/20 bg-terra-50 px-6 py-8 sm:px-10 sm:py-10">
        <div class="flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
            <div class="max-w-2xl">
                <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-terra-600">Promo bulan ini</p>
                <h2 class="mt-3 font-display text-2xl font-normal tracking-tight text-ink-900 lg:text-3xl">{{ $settings['promo_title'] }}</h2>
                <p class="mt-3 text-sm leading-relaxed text-stone-600">{{ $settings['promo_text'] }}</p>
            </div>
            <a href="https://wa.me/{{ $settings['wa_number'] ?? '6285311451127' }}?text={{ rawurlencode('Halo Pempek MADE! Saya mau klaim promo gratis ongkir.') }}"
               target="_blank" rel="noopener noreferrer"
               class="inline-flex shrink-0 items-center gap-2 rounded-md bg-terra-600 px-5 py-3 text-sm font-semibold text-ivory-50 transition-colors hover:bg-terra-700">
                Klaim promo
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </div>
    </div>
</section>
@endif

<!-- ===== MENU + KERANJANG ===== -->
<section id="menu" class="scroll-mt-16 border-y border-stone-200/80 bg-[#FAF7F2] py-16 lg:py-20">
    <div class="mx-auto max-w-6xl px-4">
        <div class="flex flex-col gap-6 border-b border-stone-200/80 pb-8 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-xl">
                <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-terra-600">Buku menu</p>
                <h2 class="mt-3 font-display text-3xl font-normal tracking-tight text-ink-900 lg:text-4xl">Menu favorit kami</h2>
                <p class="mt-3 text-[15px] leading-relaxed text-stone-600">Semua menu dibuat fresh setiap hari. Tambahkan ke keranjang lalu checkout langsung via WhatsApp.</p>
            </div>
            <p class="shrink-0 text-[11px] font-semibold uppercase tracking-[0.18em] text-stone-500">Semua harga dalam Rupiah</p>
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-6 border-b border-stone-200/80" id="category-filter">
            <button type="button" data-cat="Semua" class="cat-btn border-b-2 border-terra-600 px-1 pb-3 text-sm font-semibold text-terra-600 transition-colors">Semua</button>
            <button type="button" data-cat="Rebus" class="cat-btn border-b-2 border-transparent px-1 pb-3 text-sm font-medium text-stone-500 transition-colors hover:text-terra-600">Rebus</button>
            <button type="button" data-cat="Goreng" class="cat-btn border-b-2 border-transparent px-1 pb-3 text-sm font-medium text-stone-500 transition-colors hover:text-terra-600">Goreng</button>
            <button type="button" data-cat="Pelengkap" class="cat-btn border-b-2 border-transparent px-1 pb-3 text-sm font-medium text-stone-500 transition-colors hover:text-terra-600">Pelengkap</button>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3" id="menu-grid">
            @forelse($menu as $m)
            <article class="menu-card group flex flex-col overflow-hidden rounded-md border border-stone-200/80 bg-ivory-50" data-cat="{{ $m->category }}">
                <div class="relative aspect-[4/3] overflow-hidden border-b border-stone-200/80 bg-ivory-200">
                    @if($m->image_url)
                    <img src="{{ $m->image_url }}" alt="{{ $m->name }}" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
                    @endif
                    @if($m->badge)
                    <span class="absolute left-3 top-3 rounded-sm border border-stone-300/80 bg-ivory-50/95 px-2 py-1 text-[9px] font-semibold uppercase tracking-[0.18em] text-ink-700">
                        {{ $m->badge }}
                    </span>
                    @endif
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-terra-600/90">{{ $m->category }}</p>
                    <h3 class="mt-2 font-display text-xl font-medium leading-snug text-ink-900">{{ $m->name }}</h3>
                    <p class="mb-4 mt-2 line-clamp-3 text-[13px] leading-relaxed text-stone-600">{{ $m->description }}</p>

                    <div class="mt-auto flex items-end justify-between gap-4 border-t border-stone-200/80 pt-4">
                        <div>
                            @if($m->old_price)
                            <p class="text-[11px] tabular-nums text-stone-400 line-through">Rp {{ number_format($m->old_price, 0, ',', '.') }}</p>
                            @endif
                            <p class="mt-0.5 font-display text-lg tabular-nums leading-none text-ink-900">
                                Rp {{ number_format($m->price, 0, ',', '.') }}
                                <span class="font-sans text-[10px] font-medium uppercase tracking-[0.12em] text-stone-500">/ {{ $m->unit }}</span>
                            </p>
                        </div>
                        <button type="button" onclick="addToCart({{ $m->id }})"
                            class="inline-flex shrink-0 items-center gap-1.5 rounded-md border border-stone-300 bg-transparent px-3 py-2 text-[11px] font-semibold uppercase tracking-[0.1em] text-ink-800 transition-colors hover:border-terra-600 hover:bg-terra-600 hover:text-ivory-50">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/></svg>
                            Keranjang
                        </button>
                    </div>
                </div>
            </article>
            @empty
            <p class="col-span-full py-10 text-center text-sm text-stone-500">Belum ada menu. Tambahkan lewat panel admin.</p>
            @endforelse
        </div>

        <p class="mt-10 border-t border-stone-200/80 pt-6 text-[12px] leading-relaxed text-stone-500">
            Semua porsi dibuat sesuai pesanan. Pesanan dikonfirmasi lewat WhatsApp sebelum diantar.
        </p>
    </div>
</section>

<!-- ===== TENTANG ===== -->
<section id="tentang" class="scroll-mt-16 border-b border-stone-200/80 bg-ivory-200/50 py-16 lg:py-20">
    <div class="mx-auto grid max-w-6xl items-start gap-12 px-4 lg:grid-cols-2 lg:gap-16">
        <div class="overflow-hidden rounded-lg border border-stone-200/80 bg-ivory-300">
            <img src="https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/ea408c49296b.jpg" alt="Dapur Pempek MADE" class="aspect-[4/3] w-full object-cover" loading="lazy">
        </div>
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-terra-600">Tentang kami</p>
            <h2 class="mt-3 font-display text-3xl font-normal tracking-tight text-ink-900 lg:text-4xl">Cerita di balik Pempek MADE</h2>
            <div class="mt-5 space-y-4 text-[15px] leading-relaxed text-stone-600">
                <p>
                    Pempek MADE lahir di Sungai Gelam, Desa Talang Belido, Jambi, dari dapur keluarga sederhana yang sudah bertahun-tahun merawat resep turun temurun. Resep itu kami jaga apa adanya: adonan diuleni sendiri setiap subuh, cuko direbus dari gula aren asli, dan tidak ada bahan pengawet sama sekali.
                </p>
                <p>
                    Nama "MADE" adalah cara kami mengenang asal-usul semuanya, dari dapur kecil keluarga yang selalu membuat pempek untuk tetangga setiap kali ada acara. Kini tradisi itu lanjut ke meja Anda, lengkap dengan layanan pesan antar yang sama hangatnya seperti makan di rumah.
                </p>
            </div>
            <ul class="mt-7 space-y-3 border-t border-stone-200/80 pt-6">
                @foreach([
                    'Adonan diuleni fresh setiap hari, tanpa stok sisa',
                    'Cuko direbus sendiri dari gula aren dan bawang asli',
                    'Terlayani langsung oleh keluarga MADE, bukan pabrik',
                ] as $p)
                <li class="flex items-start gap-3">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-terra-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 6 9 17l-5-5"/></svg>
                    <span class="text-[13px] leading-relaxed text-ink-700">{{ $p }}</span>
                </li>
                @endforeach
            </ul>
            <p class="mt-7 font-display text-[15px] italic text-ink-800">&mdash; Keluarga MADE, Talang Belido</p>
        </div>
    </div>
</section>

<!-- ===== GALERI ===== -->
<section id="galeri" class="mx-auto max-w-6xl scroll-mt-16 px-4 py-16 lg:py-20">
    <div class="flex flex-col gap-4 border-b border-stone-200/80 pb-8 sm:flex-row sm:items-end sm:justify-between">
        <div class="max-w-xl">
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-terra-600">Galeri</p>
            <h2 class="mt-3 font-display text-3xl font-normal tracking-tight text-ink-900 lg:text-4xl">Galeri dapur MADE</h2>
        </div>
        <p class="max-w-sm text-[13px] leading-relaxed text-stone-500">Intip hasil olahan dapur kami, semua disajikan fresh dengan cuko pedas-asam khas.</p>
    </div>
    <div class="mt-8 grid grid-cols-2 gap-4 sm:gap-5 lg:grid-cols-3">
        @foreach([
            'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/6b95a344794b.jpg',
            'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/8b06f7bbb1eb.jpg',
            'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/efe6a01663dd.jpg',
            'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/c78b6b385c2e.jpg',
            'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/2353f33a9b8f.jpg',
            'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/24a992b517a4.jpg',
        ] as $img)
        <figure class="overflow-hidden rounded-md border border-stone-200/80 bg-ivory-200">
            <img src="{{ $img }}" alt="Galeri Pempek MADE" class="aspect-[4/3] w-full object-cover" loading="lazy">
        </figure>
        @endforeach
    </div>
</section>

<!-- ===== TESTIMONI ===== -->
<section id="testimoni" class="scroll-mt-16 border-y border-stone-200/80 bg-ivory-200/50 py-16 lg:py-20">
    <div class="mx-auto max-w-6xl px-4">
        <div class="max-w-xl">
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-terra-600">Testimoni</p>
            <h2 class="mt-3 font-display text-3xl font-normal tracking-tight text-ink-900 lg:text-4xl">Kata pelanggan kami</h2>
            <p class="mt-4 text-[15px] leading-relaxed text-stone-600">Cerita nyata dari para pelanggan yang kembali lagi dan lagi.</p>
        </div>
        <div class="mt-12 grid gap-x-14 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($testimonials as $t)
            <figure class="flex flex-col gap-4 border-t border-stone-300/70 pt-5">
                <div class="flex items-center gap-0.5" aria-label="Rating {{ $t->rating }} dari 5">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="h-3.5 w-3.5 {{ $i <= $t->rating ? 'fill-terra-600' : 'fill-stone-300' }}" viewBox="0 0 20 20"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9 4.8 17.6l1-5.8L1.5 7.7l5.9-.9L10 1.5z"/></svg>
                    @endfor
                    <span class="ml-2 text-[11px] font-semibold tabular-nums text-stone-400">{{ $t->rating }}/5</span>
                </div>
                <blockquote class="font-display text-[17px] leading-relaxed text-ink-800">&ldquo;{{ $t->text }}&rdquo;</blockquote>
                <figcaption class="mt-auto flex items-center gap-3 border-t border-stone-200/80 pt-4">
                    <span class="grid h-9 w-9 place-items-center rounded-sm border border-stone-300/80 font-display text-xs font-medium text-terra-600">{{ mb_substr($t->name, 0, 1) }}</span>
                    <span>
                        <span class="block text-[13px] font-semibold text-ink-900">{{ $t->name }}</span>
                        <span class="block text-[11px] uppercase tracking-[0.12em] text-stone-500">{{ $t->place }}</span>
                    </span>
                </figcaption>
            </figure>
            @empty
            <p class="col-span-full py-10 text-center text-sm text-stone-500">Belum ada testimoni.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- ===== FAQ ===== -->
<section id="faq" class="mx-auto max-w-3xl scroll-mt-16 px-4 py-16 lg:py-20">
    <div class="max-w-xl">
        <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-terra-600">FAQ</p>
        <h2 class="mt-3 font-display text-3xl font-normal tracking-tight text-ink-900 lg:text-4xl">Pertanyaan yang sering diajukan</h2>
        <p class="mt-4 text-[15px] leading-relaxed text-stone-600">Masih bingung? Jawabannya mungkin sudah ada di sini.</p>
    </div>
    <div class="mt-10 border-t border-stone-200/80">
        @forelse($faqs as $f)
        <details class="group border-b border-stone-200/80">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-6 py-4 font-display text-[17px] text-ink-900 transition-colors hover:text-terra-600 [&::-webkit-details-marker]:hidden">
                {{ $f->question }}
                <svg class="h-4 w-4 shrink-0 text-terra-600 transition-transform duration-200 group-open:rotate-45" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/></svg>
            </summary>
            <p class="pb-5 pr-10 text-[13px] leading-relaxed text-stone-600">{{ $f->answer }}</p>
        </details>
        @empty
        <p class="py-10 text-center text-sm text-stone-500">Belum ada FAQ.</p>
        @endforelse
    </div>
</section>

<!-- ===== KONTAK ===== -->
<section id="kontak" class="scroll-mt-16 border-t border-stone-200/80 py-16 lg:py-20">
    <div class="mx-auto max-w-6xl px-4">
        <div class="max-w-xl">
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-terra-600">Kontak</p>
            <h2 class="mt-3 font-display text-3xl font-normal tracking-tight text-ink-900 lg:text-4xl">Kunjungi atau hubungi kami</h2>
            <p class="mt-4 text-[15px] leading-relaxed text-stone-600">Makan langsung di tempat, atau pesan dan kami antar sampai rumah.</p>
        </div>

        <div class="mt-12 grid gap-x-12 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
            <div class="border-t border-stone-300/70 pt-5">
                <svg class="h-5 w-5 text-terra-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.4 3.5h2.9l1.4 3.8-1.9 1.4a12.5 12.5 0 0 0 6.5 6.5l1.4-1.9 3.8 1.4v2.9a2 2 0 0 1-2.2 2A17.5 17.5 0 0 1 4.4 5.7a2 2 0 0 1 2-2.2Z"/></svg>
                <h3 class="mt-4 text-[10px] font-semibold uppercase tracking-[0.18em] text-stone-500">WhatsApp / Telepon</h3>
                <p class="mt-2 font-display text-[17px] tabular-nums text-ink-900">{{ $settings['phone_display'] ?? '0853-1145-1127' }}</p>
                <a href="https://wa.me/{{ $settings['wa_number'] ?? '6285311451127' }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex items-center gap-1.5 text-[12px] font-semibold text-terra-600 transition-colors hover:text-terra-700">
                    Chat sekarang
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </div>
            <div class="border-t border-stone-300/70 pt-5">
                <svg class="h-5 w-5 text-terra-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                <h3 class="mt-4 text-[10px] font-semibold uppercase tracking-[0.18em] text-stone-500">Alamat</h3>
                <p class="mt-2 text-[13px] leading-relaxed text-ink-800">{{ $settings['address'] ?? '-' }}</p>
                @if(!empty($settings['maps_url']))
                <a href="{{ $settings['maps_url'] }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex items-center gap-1.5 text-[12px] font-semibold text-terra-600 transition-colors hover:text-terra-700">
                    Buka Google Maps
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
                @endif
            </div>
            <div class="border-t border-stone-300/70 pt-5">
                <svg class="h-5 w-5 text-terra-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5V12l3 2"/></svg>
                <h3 class="mt-4 text-[10px] font-semibold uppercase tracking-[0.18em] text-stone-500">Jam buka</h3>
                <p class="mt-2 text-[13px] leading-relaxed tabular-nums text-ink-800">{{ $settings['hours'] ?? '-' }}</p>
            </div>
            <div class="border-t border-stone-300/70 pt-5">
                <svg class="h-5 w-5 text-terra-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 11.5a8 8 0 0 1-11.8 7L4 20l1.5-4.2A8 8 0 1 1 20 11.5Z"/></svg>
                <h3 class="mt-4 text-[10px] font-semibold uppercase tracking-[0.18em] text-stone-500">Sosial media</h3>
                <p class="mt-2 text-[13px] leading-relaxed text-ink-800">Instagram, Facebook &amp; TikTok</p>
                @if(!empty($settings['instagram_url']))
                <a href="{{ $settings['instagram_url'] }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex items-center gap-1.5 text-[12px] font-semibold text-terra-600 transition-colors hover:text-terra-700">
                    Lihat Instagram
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
                @endif
            </div>
        </div>

        <div class="mt-16 rounded-lg bg-ink-900 px-6 py-12 text-center sm:px-10">
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-terra-300">Pesan sekarang</p>
            <h3 class="mt-3 font-display text-2xl font-normal tracking-tight text-ivory-100 sm:text-3xl">Lapar? Pempek MADE siap diantar.</h3>
            <p class="mx-auto mt-3 max-w-lg text-[13px] leading-relaxed text-stone-400">Pesan sekarang via WhatsApp dan nikmati pempek segar langsung di rumah Anda hari ini.</p>
            <a href="https://wa.me/{{ $settings['wa_number'] ?? '6285311451127' }}?text={{ rawurlencode('Halo Pempek MADE! Saya mau pesan pempek.') }}"
               target="_blank" rel="noopener noreferrer"
               class="mt-7 inline-flex items-center gap-2 rounded-md bg-terra-600 px-6 py-3 text-sm font-semibold text-ivory-50 transition-colors hover:bg-terra-700">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5.1-1.3A10 10 0 1 0 12 2Zm5.2 14.2c-.2.6-1.2 1.2-1.7 1.2-.4.1-1 .1-1.6-.1-.4-.1-.9-.3-1.5-.5-2.6-1.1-4.3-3.7-4.4-3.9-.1-.2-1.1-1.5-1.1-2.8s.7-2 .9-2.2c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5s.7 1.8.8 1.9c.1.1.1.3 0 .5-.3.6-.7.9-.5 1.2.7 1.2 1.6 2 2.7 2.6.3.2.5.1.7-.1.2-.2.8-.9 1-1.2.2-.3.4-.2.7-.1.3.1 1.7.8 2 1s.5.3.6.5c0 .1 0 .7-.1 1.1Z"/></svg>
                Pesan via WhatsApp
            </a>
        </div>
    </div>
</section>

<!-- ===== DRAWER KERANJANG ===== -->
<div id="cart-overlay" class="hidden fixed inset-0 z-50 bg-ink-900/40" onclick="closeCart()"></div>
<aside id="cart-drawer" class="fixed right-0 top-0 z-50 flex h-full w-full max-w-md translate-x-full flex-col border-l border-stone-200/80 bg-ivory-100 transition-transform duration-300" aria-label="Keranjang belanja">
    <div class="flex items-start justify-between gap-4 border-b border-stone-200/80 px-5 py-4">
        <div>
            <h2 class="font-display text-lg font-medium text-ink-900">Keranjang pesanan</h2>
            <p class="mt-1 text-[11px] leading-relaxed text-stone-500">Atur pesananmu, lalu kirim ke WhatsApp untuk checkout.</p>
        </div>
        <button type="button" onclick="closeCart()" aria-label="Tutup keranjang" class="grid h-8 w-8 shrink-0 place-items-center rounded-md border border-stone-300 text-ink-700 transition-colors hover:border-stone-400 hover:bg-white">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6 6 18"/></svg>
        </button>
    </div>

    <div id="cart-empty" class="hidden flex-1 flex-col items-center justify-center gap-4 py-10 text-center">
        <svg class="h-10 w-10 text-stone-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12l1 13H5L6 7Zm3 0V6a3 3 0 1 1 6 0v1"/></svg>
        <p class="max-w-[16rem] text-[13px] leading-relaxed text-stone-500">Keranjang masih kosong. Yuk pilih menu favoritmu.</p>
        <button type="button" onclick="closeCart()" class="rounded-md border border-stone-300 px-4 py-2 text-[13px] font-semibold text-ink-800 transition-colors hover:border-stone-400 hover:bg-white">Lihat menu</button>
    </div>

    <div id="cart-body" class="max-h-96 flex-1 overflow-y-auto px-5">
        <!-- item keranjang dirender oleh JS -->
    </div>

    <div id="cart-footer" class="space-y-4 border-t border-stone-200/80 bg-ivory-50 px-5 py-5">
        <div class="flex items-baseline justify-between border-b border-stone-200/80 pb-3">
            <span class="text-[11px] font-semibold uppercase tracking-[0.15em] text-stone-500">Subtotal</span>
            <span id="cart-total" class="font-display text-lg tabular-nums text-ink-900">Rp 0</span>
        </div>
        <div class="space-y-3">
            <div>
                <label for="checkout-name" class="text-[10px] font-semibold uppercase tracking-[0.15em] text-stone-500">Nama pemesan</label>
                <input id="checkout-name" type="text" placeholder="cth: Budi" class="mt-1.5 w-full rounded-md border border-stone-300 bg-white px-3 py-2.5 text-[13px] text-ink-900 placeholder:text-stone-400 focus:border-terra-500 focus:outline-none focus:ring-2 focus:ring-terra-500/15">
            </div>
            <div>
                <label for="checkout-address" class="text-[10px] font-semibold uppercase tracking-[0.15em] text-stone-500">Alamat antar (opsional)</label>
                <input id="checkout-address" type="text" placeholder="cth: RT 03, Sungai Gelam" class="mt-1.5 w-full rounded-md border border-stone-300 bg-white px-3 py-2.5 text-[13px] text-ink-900 placeholder:text-stone-400 focus:border-terra-500 focus:outline-none focus:ring-2 focus:ring-terra-500/15">
            </div>
            <div>
                <label for="checkout-note" class="text-[10px] font-semibold uppercase tracking-[0.15em] text-stone-500">Catatan (opsional)</label>
                <textarea id="checkout-note" rows="2" placeholder="cth: cuko dipisah, tanpa pedas" class="mt-1.5 w-full rounded-md border border-stone-300 bg-white px-3 py-2.5 text-[13px] text-ink-900 placeholder:text-stone-400 focus:border-terra-500 focus:outline-none focus:ring-2 focus:ring-terra-500/15"></textarea>
            </div>
        </div>
        <button type="button" onclick="checkout()"
            class="w-full rounded-md bg-terra-600 px-4 py-3 text-[13px] font-semibold text-ivory-50 transition-colors hover:bg-terra-700">
            Checkout via WhatsApp
        </button>
    </div>
</aside>

@endsection

@section('scripts')
<script>
(function () {
    'use strict';

    // ===== Data menu (dari database, dirender Laravel) =====
    var MENU = {!! json_encode($menu->map(fn ($m) => [
        'id' => $m->id,
        'name' => $m->name,
        'price' => $m->price,
        'unit' => $m->unit,
        'category' => $m->category,
    ])->values()) !!};

    var WA_NUMBER = '{{ $settings['wa_number'] ?? '6285311451127' }}';
    var STORE_NAME = '{{ $settings['site_name'] ?? 'Pempek MADE' }}';
    var STORE_KEY = 'pempek-made-cart';

    var cart = {};
    try { cart = JSON.parse(localStorage.getItem(STORE_KEY) || '{}'); } catch (e) { cart = {}; }

    var fmt = function (n) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(n); };
    var find = function (id) {
        for (var i = 0; i < MENU.length; i++) { if (MENU[i].id === id) return MENU[i]; }
        return null;
    };

    // ===== Drawer =====
    var drawer = document.getElementById('cart-drawer');
    var overlay = document.getElementById('cart-overlay');
    window.openCart = function () {
        drawer.classList.remove('translate-x-full');
        overlay.classList.remove('hidden');
        renderCart();
    };
    window.closeCart = function () {
        drawer.classList.add('translate-x-full');
        overlay.classList.add('hidden');
    };

    // ===== Keranjang =====
    window.addToCart = function (id) {
        cart[id] = (cart[id] || 0) + 1;
        save();
        toast('Ditambahkan ke keranjang: ' + (find(id) ? find(id).name : 'Menu'));
    };

    window.setQty = function (id, qty) {
        if (qty <= 0) { delete cart[id]; } else { cart[id] = qty; }
        save();
    };

    function save() {
        try { localStorage.setItem(STORE_KEY, JSON.stringify(cart)); } catch (e) {}
        renderCart();
    }

    function totals() {
        var count = 0, total = 0;
        Object.keys(cart).forEach(function (id) {
            var m = find(Number(id));
            if (!m) return;
            count += cart[id];
            total += cart[id] * m.price;
        });
        return { count: count, total: total };
    }

    function renderCart() {
        var body = document.getElementById('cart-body');
        var badge = document.getElementById('cart-badge');
        var empty = document.getElementById('cart-empty');
        var footer = document.getElementById('cart-footer');
        var t = totals();

        badge.textContent = t.count;
        badge.classList.toggle('hidden', t.count === 0);

        var ids = Object.keys(cart);
        empty.classList.toggle('hidden', ids.length > 0);
        empty.classList.toggle('flex', ids.length === 0);
        footer.classList.toggle('hidden', ids.length === 0);

        var html = '';
        ids.forEach(function (id) {
            var m = find(Number(id));
            if (!m) return;
            html += '' +
            '<div class="flex items-start justify-between gap-4 border-b border-stone-200/80 py-3">' +
              '<div class="min-w-0">' +
                '<p class="truncate text-[13px] font-semibold text-ink-900">' + m.name + '</p>' +
                '<p class="mt-0.5 text-[11px] tabular-nums text-stone-500">' + fmt(m.price) + ' / ' + m.unit + '</p>' +
              '</div>' +
              '<div class="flex shrink-0 items-center gap-1">' +
                '<button type="button" aria-label="Kurangi" onclick="setQty(' + id + ',' + (cart[id] - 1) + ')" class="grid h-7 w-7 place-items-center rounded-md border border-stone-300 text-ink-700 transition-colors hover:border-stone-400 hover:bg-white">-</button>' +
                '<span class="w-7 text-center text-[13px] font-medium tabular-nums text-ink-900">' + cart[id] + '</span>' +
                '<button type="button" aria-label="Tambah" onclick="setQty(' + id + ',' + (cart[id] + 1) + ')" class="grid h-7 w-7 place-items-center rounded-md border border-stone-300 text-ink-700 transition-colors hover:border-stone-400 hover:bg-white">+</button>' +
              '</div>' +
            '</div>';
        });
        body.innerHTML = html;
        document.getElementById('cart-total').textContent = fmt(t.total);
    }

    // ===== Checkout: simpan pesanan ke database lalu buka WhatsApp =====
    window.checkout = function () {
        var t = totals();
        if (t.count === 0) return;

        var items = Object.keys(cart).map(function (id) {
            return { id: Number(id), qty: cart[id] };
        });

        fetch('{{ route('orders.store') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                customer_name: document.getElementById('checkout-name').value,
                address: document.getElementById('checkout-address').value,
                note: document.getElementById('checkout-note').value,
                items: items
            })
        }).catch(function () { /* pesanan tetap bisa lanjut via WA */ });

        // Susun pesan WhatsApp
        var lines = [];
        var no = 1;
        items.forEach(function (it) {
            var m = find(it.id);
            if (!m) return;
            lines.push(no + '. ' + m.name + ' x' + it.qty + ' (' + m.unit + ') = ' + fmt(m.price * it.qty));
            no++;
        });

        var name = document.getElementById('checkout-name').value || '-';
        var addr = document.getElementById('checkout-address').value || '-';
        var note = document.getElementById('checkout-note').value || '-';

        var msg = 'Halo ' + STORE_NAME + '! Saya mau memesan:\n\n' +
            lines.join('\n') + '\n\nTotal: ' + fmt(t.total) +
            '\n\nNama: ' + name + '\nAlamat: ' + addr + '\nCatatan: ' + note +
            '\n\nTerima kasih!';

        window.open('https://wa.me/' + WA_NUMBER + '?text=' + encodeURIComponent(msg), '_blank');

        cart = {};
        save();
        closeCart();
        toast('Pesanan terkirim! Lanjutkan chat di WhatsApp ya.');
    };

    // ===== Filter kategori =====
    document.querySelectorAll('.cat-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var cat = btn.getAttribute('data-cat');
            document.querySelectorAll('.cat-btn').forEach(function (b) {
                b.className = 'cat-btn border-b-2 border-transparent px-1 pb-3 text-sm font-medium text-stone-500 transition-colors hover:text-terra-600';
            });
            btn.className = 'cat-btn border-b-2 border-terra-600 px-1 pb-3 text-sm font-semibold text-terra-600 transition-colors';
            document.querySelectorAll('.menu-card').forEach(function (card) {
                card.classList.toggle('hidden', cat !== 'Semua' && card.getAttribute('data-cat') !== cat);
            });
        });
    });

    // ===== Toast sederhana =====
    var toastTimer;
    function toast(text) {
        var el = document.getElementById('app-toast');
        if (!el) {
            el = document.createElement('div');
            el.id = 'app-toast';
            el.className = 'fixed bottom-6 left-1/2 -translate-x-1/2 z-[60] rounded-md bg-ink-900 px-4 py-2.5 text-[13px] font-medium text-ivory-100 shadow-lg transition-opacity duration-300';
            document.body.appendChild(el);
        }
        el.textContent = text;
        el.style.opacity = '1';
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { el.style.opacity = '0'; }, 2500);
    }

    renderCart();
})();
</script>
@endsection