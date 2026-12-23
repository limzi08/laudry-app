<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $brand = config('laundry.name', config('app.name'));
        $services = $services ?? collect();
    @endphp

    <title>{{ $brand }} - Laundry antar-jemput dengan pelacakan status</title>
    <meta name="description" content="Pesan laundry dari rumah, lacak setiap tahap cucian, dan bayar online. Nota dilengkapi QR code untuk cek status.">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif; }
        [x-cloak] { display: none !important; }
        .dots {
            background-image: radial-gradient(#d6d3cd 1px, transparent 1px);
            background-size: 16px 16px;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; }
        }
    </style>
</head>

<body class="bg-white text-gray-950 antialiased">

    {{-- ===================== NAVIGASI ===================== --}}
    <header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-gray-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between border-x border-gray-200 px-6">
            <div class="flex items-center gap-10">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-semibold">
                    <svg viewBox="0 0 32 32" class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="5" y="3" width="22" height="26" rx="4"/>
                        <circle cx="16" cy="18" r="6"/>
                        <path d="M11 18c1.5-1.6 3-1.6 5 0s3.5 1.6 5 0" stroke-linecap="round"/>
                        <circle cx="10" cy="8" r="1" fill="currentColor" stroke="none"/>
                        <circle cx="14" cy="8" r="1" fill="currentColor" stroke="currentColor"/>
                    </svg>
                    <span class="hidden sm:inline">{{ $brand }}</span>
                </a>

                <nav class="hidden items-center gap-7 text-sm text-gray-600 md:flex">
                    <a href="#fitur" class="hover:text-gray-950">Fitur</a>
                    <a href="#layanan" class="hover:text-gray-950">Layanan</a>
                    <a href="#alur" class="hover:text-gray-950">Alur cucian</a>
                    <a href="{{ route('track.index') }}" class="hover:text-gray-950">Lacak</a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center gap-2 bg-gray-950 px-4 py-2.5 text-sm font-medium text-white hover:bg-gray-800">
                        Buka dashboard
                        <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 3l5 5-5 5"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden px-3 py-2 text-sm text-gray-600 hover:text-gray-950 sm:block">Masuk</a>
                    <a href="{{ route('orders.create') }}"
                       class="inline-flex items-center gap-2 bg-gray-950 px-4 py-2.5 text-sm font-medium text-white hover:bg-gray-800">
                        Pesan laundry
                        <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 3l5 5-5 5"/></svg>
                    </a>
                @endauth

                <button type="button" class="p-2 text-gray-600 md:hidden" @click="open = ! open" aria-label="Buka menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="open" x-cloak class="border-t border-gray-200 md:hidden">
            <div class="mx-auto flex max-w-6xl flex-col px-6 py-3 text-sm text-gray-700">
                <a href="#fitur" @click="open = false" class="py-2.5">Fitur</a>
                <a href="#layanan" @click="open = false" class="py-2.5">Layanan</a>
                <a href="#alur" @click="open = false" class="py-2.5">Alur cucian</a>
                <a href="{{ route('track.index') }}" class="py-2.5">Lacak</a>
                @guest
                    <a href="{{ route('login') }}" class="py-2.5">Masuk</a>
                @endguest
            </div>
        </div>
    </header>

    {{-- Semua konten berada dalam bingkai bergaris tipis seperti laravel.com --}}
    <div class="mx-auto max-w-6xl border-x border-gray-200">

        {{-- ===================== HERO ===================== --}}
        <section class="px-6 pb-16 pt-16 sm:px-10 lg:pb-24 lg:pt-24">
            <h1 class="max-w-4xl text-4xl font-semibold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl">
                {{ $brand }}. Cucian bersih, tanpa ribet.
                <span class="text-gray-400">
                    Pesan dari rumah, pantau tiap tahap, dan bayar online. Serahkan cucianmu, kami urus sisanya.
                </span>
            </h1>

            <div class="mt-10 flex flex-wrap items-center gap-3">
                <a href="{{ route('orders.create') }}"
                   class="inline-flex items-center gap-2 bg-gray-950 px-5 py-3 text-sm font-medium text-white hover:bg-gray-800">
                    Pesan laundry
                    <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 3l5 5-5 5"/></svg>
                </a>
                <a href="#layanan" class="border border-gray-300 px-5 py-3 text-sm font-medium hover:border-gray-950">
                    Lihat layanan dan harga
                </a>
            </div>

            {{-- Form lacak: langsung berfungsi dengan route track.search --}}
            <form method="POST" action="{{ route('track.search') }}" class="mt-12 max-w-lg">
                @csrf
                <label for="order_code" class="mb-2 block text-sm text-gray-500">Sudah punya kode order? Lacak cucianmu di sini.</label>
                <div class="flex border border-gray-300 focus-within:border-gray-950">
                    <input id="order_code" name="order_code" value="{{ old('order_code') }}"
                           placeholder="Contoh: LDR-261215-AB12"
                           class="min-w-0 flex-1 border-0 bg-transparent px-4 py-3 text-sm placeholder-gray-400 focus:ring-0">
                    <button class="border-l border-gray-300 px-5 text-sm font-medium hover:bg-gray-50">Lacak</button>
                </div>
                @error('order_code')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </form>
        </section>

        {{-- ===================== JALUR CEPAT ===================== --}}
        <section class="grid grid-cols-2 border-t border-gray-200 sm:grid-cols-4">
            @foreach ([
                ['6 tahap', 'status tercatat dengan waktu'],
                ['QR code', 'di setiap nota untuk cek status'],
                ['Otomatis', 'estimasi selesai tiap layanan'],
                ['Email', 'notifikasi saat status berubah'],
            ] as [$big, $small])
                <div class="border-gray-200 px-6 py-6 odd:border-r sm:border-r sm:px-8 sm:last:border-r-0 [&:nth-child(n+3)]:border-t sm:[&:nth-child(n+3)]:border-t-0">
                    <p class="text-xl font-semibold">{{ $big }}</p>
                    <p class="mt-1 text-sm text-gray-500">{{ $small }}</p>
                </div>
            @endforeach
        </section>

        {{-- ===================== FITUR (interaktif) ===================== --}}
        <section id="fitur" class="scroll-mt-16 border-t border-gray-200 px-6 py-16 sm:px-10 lg:py-24">
            <h2 class="max-w-3xl text-3xl font-semibold leading-tight tracking-tight sm:text-4xl">
                Dari pesan sampai nota.
                <span class="text-gray-400">Semua langkah laundry ada di satu tempat.</span>
            </h2>

            @php
                $features = [
                    1 => ['Pesan online', 'Antar-jemput atau datang langsung'],
                    2 => ['Lacak status', 'Timeline setiap tahap cucian'],
                    3 => ['Bayar online', 'QRIS, virtual account, dan kartu'],
                    4 => ['Nota ber-QR', 'Invoice PDF yang bisa dipindai'],
                ];
            @endphp

            <div class="mt-14 grid items-start gap-12 lg:grid-cols-2"
                 x-data="{ tab: 1, paused: false }"
                 x-init="if (! matchMedia('(prefers-reduced-motion: reduce)').matches) { setInterval(() => { if (! paused) tab = tab % 4 + 1 }, 5000) }"
                 @mouseenter="paused = true" @mouseleave="paused = false">

                {{-- Gambar peraga --}}
                <div>
                    <p class="mb-3 flex items-center gap-2 font-mono text-xs text-gray-500">
                        <span class="inline-block h-3 w-3 border border-gray-500"></span>
                        FIG.0<span x-text="tab"></span>
                    </p>

                    <div class="dots relative h-[22rem] overflow-hidden border border-gray-200 bg-[#fbfbfa]">

                        {{-- 1. Pesan --}}
                        <div x-show="tab === 1" x-transition.opacity.duration.300ms class="absolute inset-0 flex items-center justify-center p-6">
                            <div class="w-full max-w-sm border border-gray-200 bg-white p-5 shadow-sm">
                                <p class="text-sm font-medium">Pesanan baru</p>
                                <div class="mt-4 space-y-3 text-sm">
                                    <div class="flex justify-between gap-4">
                                        <span>Cuci + Setrika <span class="text-gray-400">3,5 kg</span></span>
                                        <span>Rp 31.500</span>
                                    </div>
                                    <div class="flex justify-between gap-4">
                                        <span>Selimut / Bed Cover <span class="text-gray-400">1 pcs</span></span>
                                        <span>Rp 25.000</span>
                                    </div>
                                </div>
                                <div class="mt-4 flex justify-between border-t border-gray-200 pt-4 font-semibold">
                                    <span>Total</span><span>Rp 56.500</span>
                                </div>
                                <div class="mt-4 bg-gray-950 py-2.5 text-center text-sm font-medium text-white">Buat pesanan</div>
                            </div>
                        </div>

                        {{-- 2. Lacak (kartu biru seperti pr-142 di laravel.com) --}}
                        <div x-show="tab === 2" x-cloak x-transition.opacity.duration.300ms class="absolute inset-0 flex items-center justify-center p-6">
                            <div class="w-full max-w-sm bg-[#1f3bff] p-2 text-white shadow-sm">
                                <div class="border border-white/40 p-5">
                                    <div class="flex items-start justify-between gap-4">
                                        <p class="text-2xl font-semibold tracking-tight">LDR-261215-PWL2</p>
                                        <p class="font-mono text-[10px] text-white/70">lacak.cucian</p>
                                    </div>
                                    <ul class="mt-5 space-y-2 text-sm">
                                        @foreach (['Menunggu dijemput', 'Diterima', 'Dicuci', 'Disetrika', 'Siap diambil/diantar', 'Selesai'] as $i => $label)
                                            <li class="flex items-center gap-3 {{ $i > 3 ? 'text-white/50' : '' }}">
                                                <span class="flex h-4 w-4 items-center justify-center rounded-full text-[10px]
                                                    {{ $i < 3 ? 'bg-white text-[#1f3bff]' : ($i === 3 ? 'ring-2 ring-white' : 'border border-white/40') }}">
                                                    {{ $i < 3 ? '✓' : '' }}
                                                </span>
                                                <span class="{{ $i === 3 ? 'font-semibold' : '' }}">{{ $label }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>

                        {{-- 3. Bayar --}}
                        <div x-show="tab === 3" x-cloak x-transition.opacity.duration.300ms class="absolute inset-0 flex items-center justify-center p-6">
                            <div class="w-full max-w-sm border border-gray-200 bg-white p-5 shadow-sm">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium">Pilih metode bayar</p>
                                    <p class="text-sm text-gray-500">Rp 56.500</p>
                                </div>
                                <div class="mt-4 grid grid-cols-2 gap-2 text-sm">
                                    @foreach (['QRIS', 'Virtual account', 'Kartu kredit', 'E-wallet'] as $m)
                                        <div class="border px-3 py-2.5 {{ $loop->first ? 'border-gray-950' : 'border-gray-200 text-gray-600' }}">{{ $m }}</div>
                                    @endforeach
                                </div>
                                <div class="mt-4 flex items-center gap-2 bg-emerald-50 px-3 py-2.5 text-sm text-emerald-800">
                                    <span class="flex h-4 w-4 items-center justify-center rounded-full bg-emerald-600 text-[10px] text-white">✓</span>
                                    Pembayaran diterima. Order lunas.
                                </div>
                            </div>
                        </div>

                        {{-- 4. Nota --}}
                        <div x-show="tab === 4" x-cloak x-transition.opacity.duration.300ms class="absolute inset-0 flex items-center justify-center p-6">
                            <div class="w-full max-w-xs border border-gray-200 bg-white p-5 text-center shadow-sm">
                                <p class="text-sm font-semibold">{{ $brand }}</p>
                                <p class="mt-0.5 text-xs text-gray-500">Invoice LDR-261215-PWL2</p>

                                @php
                                    // Pola QR dekoratif (bukan QR sungguhan)
                                    $cells = [];
                                    for ($r = 0; $r < 9; $r++) {
                                        for ($c = 0; $c < 9; $c++) {
                                            $corner = ($r < 3 && $c < 3) || ($r < 3 && $c > 5) || ($r > 5 && $c < 3);
                                            if ($corner) {
                                                $lr = $r > 5 ? $r - 6 : $r;
                                                $lc = $c > 5 ? $c - 6 : $c;
                                                $cells[] = ! ($lr === 1 && $lc === 1);
                                            } else {
                                                $cells[] = (($r * 5 + $c * 3 + $r * $c) % 7) < 3;
                                            }
                                        }
                                    }
                                @endphp
                                <div class="mx-auto mt-4 grid h-28 w-28 grid-cols-9 gap-px">
                                    @foreach ($cells as $on)
                                        <span class="{{ $on ? 'bg-gray-950' : 'bg-white' }}"></span>
                                    @endforeach
                                </div>

                                <p class="mt-3 text-xs text-gray-500">Pindai untuk cek status cucian</p>
                                <div class="mt-4 flex justify-between border-t border-dashed border-gray-300 pt-3 text-sm font-semibold">
                                    <span>Total</span><span>Rp 56.500</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Daftar fitur --}}
                <div class="border-t border-gray-200">
                    @foreach ($features as $n => [$title, $desc])
                        <button type="button" @click="tab = {{ $n }}"
                                class="flex w-full items-start gap-5 border-b border-gray-200 py-5 text-left"
                                :aria-current="tab === {{ $n }}">
                            <span class="w-6 pt-1.5 font-mono text-xs transition-colors"
                                  :class="tab === {{ $n }} ? 'text-gray-950' : 'text-gray-400'">0{{ $n }}</span>
                            <span class="flex-1 sm:flex sm:items-baseline sm:gap-6">
                                <span class="block text-lg font-medium transition-colors sm:w-40"
                                      :class="tab === {{ $n }} ? 'text-gray-950' : 'text-gray-400'">{{ $title }}</span>
                                <span class="block text-gray-500">{{ $desc }}</span>
                            </span>
                            <svg class="mt-2 h-4 w-4 shrink-0 text-gray-400" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M6 3l5 5-5 5"/></svg>
                        </button>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===================== LAYANAN & HARGA (dari database) ===================== --}}
        <section id="layanan" class="scroll-mt-16 border-t border-gray-200 px-6 py-16 sm:px-10 lg:py-24">
            <div class="grid gap-10 lg:grid-cols-3">
                <div>
                    <h2 class="text-3xl font-semibold leading-tight tracking-tight sm:text-4xl">
                        Layanan dan harga.
                        <span class="text-gray-400">Jelas sejak awal.</span>
                    </h2>
                    <p class="mt-4 text-gray-500">Harga yang kamu lihat saat memesan tidak berubah, meski daftar harga diperbarui kemudian.</p>
                </div>

                <ul class="border-t border-gray-200 lg:col-span-2">
                    @php
                        $list = $services->isNotEmpty()
                            ? $services->map(function ($s) {
                                $h = $s->est_duration_hours;
                                return [
                                    $s->name,
                                    $h >= 24 && $h % 24 === 0 ? ($h / 24) . ' hari' : $h . ' jam',
                                    'Rp ' . number_format($s->price, 0, ',', '.') . ' / ' . $s->unit,
                                ];
                            })->all()
                            : [
                                ['Cuci Kiloan', '2 hari', 'Rp 7.000 / kg'],
                                ['Cuci + Setrika', '2 hari', 'Rp 9.000 / kg'],
                                ['Setrika Saja', '1 hari', 'Rp 5.000 / kg'],
                                ['Express (6 jam)', '6 jam', 'Rp 15.000 / kg'],
                                ['Selimut / Bed Cover', '3 hari', 'Rp 25.000 / pcs'],
                            ];
                    @endphp

                    @foreach ($list as [$name, $est, $price])
                        <li class="flex items-baseline justify-between gap-4 border-b border-gray-200 py-5">
                            <div>
                                <p class="text-lg font-medium">{{ $name }}</p>
                                <p class="text-sm text-gray-500">Estimasi selesai {{ $est }}</p>
                            </div>
                            <p class="whitespace-nowrap font-medium">{{ $price }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- ===================== ALUR CUCIAN ===================== --}}
        <section id="alur" class="scroll-mt-16 border-t border-gray-200 px-6 py-16 sm:px-10 lg:py-24">
            <h2 class="max-w-3xl text-3xl font-semibold leading-tight tracking-tight sm:text-4xl">
                Enam tahap, semuanya tercatat.
                <span class="text-gray-400">Kamu selalu tahu cucianmu sedang di mana.</span>
            </h2>

            @php
                $steps = [
                    ['Menunggu dijemput', 'Kurir menuju alamatmu.'],
                    ['Diterima', 'Cucian masuk antrean.'],
                    ['Dicuci', 'Proses pencucian berjalan.'],
                    ['Disetrika', 'Dirapikan dan dilipat.'],
                    ['Siap diambil/diantar', 'Tinggal dijemput atau diantar.'],
                    ['Selesai', 'Pesanan tuntas.'],
                ];
            @endphp

            <ol class="mt-14 grid gap-x-6 gap-y-8 sm:grid-cols-2 lg:grid-cols-6">
                @foreach ($steps as $i => [$label, $text])
                    <li class="border-t border-gray-950 pt-4">
                        <p class="font-mono text-xs text-gray-500">{{ $i + 1 }}</p>
                        <p class="mt-3 font-medium">{{ $label }}</p>
                        <p class="mt-1 text-sm text-gray-500">{{ $text }}</p>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- ===================== UNTUK PEMILIK LAUNDRY ===================== --}}
        <section class="border-t border-gray-200">
            <div class="px-6 pb-10 pt-16 sm:px-10 lg:pt-24">
                <h2 class="max-w-3xl text-3xl font-semibold leading-tight tracking-tight sm:text-4xl">
                    Untuk pemilik dan kasir.
                    <span class="text-gray-400">Kelola order tanpa buku catatan.</span>
                </h2>
            </div>

            <div class="grid border-t border-gray-200 md:grid-cols-3 md:divide-x md:divide-gray-200">
                @foreach ([
                    ['Kasir cepat', 'Input order untuk pelanggan yang datang langsung, ubah status dengan satu klik, lalu cetak struk 80 mm.'],
                    ['Laporan siap pakai', 'Lihat pendapatan harian dan bulanan, layanan terlaris, lalu ekspor laporan ke Excel atau PDF.'],
                    ['Akses sesuai peran', 'Admin, kasir, dan pelanggan punya hak akses berbeda. Setiap perubahan status tercatat siapa yang melakukannya.'],
                ] as [$title, $text])
                    <div class="border-b border-gray-200 px-6 py-10 sm:px-10 md:border-b-0">
                        <h3 class="text-lg font-medium">{{ $title }}</h3>
                        <p class="mt-3 text-gray-500">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ===================== AJAKAN ===================== --}}
        <section class="border-t border-gray-200 bg-gray-950 px-6 py-16 text-white sm:px-10 lg:py-24">
            <h2 class="max-w-3xl text-3xl font-semibold leading-tight tracking-tight sm:text-5xl">
                Cucian menumpuk?
                <span class="text-gray-400">Serahkan ke kami, lalu pantau dari HP.</span>
            </h2>

            <div class="mt-10 flex flex-wrap gap-3">
                @auth
                    <a href="{{ route('orders.create') }}" class="bg-white px-5 py-3 text-sm font-medium text-gray-950 hover:bg-gray-200">
                        Buat pesanan
                    </a>
                @else
                    <a href="{{ route('register') }}" class="bg-white px-5 py-3 text-sm font-medium text-gray-950 hover:bg-gray-200">
                        Daftar gratis
                    </a>
                    <a href="{{ route('login') }}" class="border border-gray-600 px-5 py-3 text-sm font-medium hover:border-white">
                        Masuk
                    </a>
                @endauth
            </div>
        </section>

        {{-- ===================== FOOTER ===================== --}}
        <footer class="grid gap-10 border-t border-gray-200 px-6 py-12 text-sm sm:px-10 md:grid-cols-3">
            <div>
                <p class="font-semibold">{{ $brand }}</p>
                <p class="mt-2 max-w-xs text-gray-500">{{ config('laundry.address') }}</p>
                <p class="mt-1 text-gray-500">Telp. {{ config('laundry.phone') }}</p>
            </div>

            <div>
                <p class="font-medium">Menu</p>
                <ul class="mt-3 space-y-2 text-gray-500">
                    <li><a href="#fitur" class="hover:text-gray-950">Fitur</a></li>
                    <li><a href="#layanan" class="hover:text-gray-950">Layanan dan harga</a></li>
                    <li><a href="{{ route('track.index') }}" class="hover:text-gray-950">Lacak cucian</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-gray-950">Masuk</a></li>
                </ul>
            </div>

            <div class="text-gray-500 md:text-right">
                <p>&copy; {{ date('Y') }} {{ $brand }}</p>
                <p class="mt-1">Dibuat dengan Laravel.</p>
            </div>
        </footer>
    </div>
</body>
</html>