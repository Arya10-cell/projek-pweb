<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AntriNik')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                },
            },
        };
    </script>
    <style>
        ::selection { background: #dbe4ff; color: #1d3584; }
        .sidebar-scroll::-webkit-scrollbar { width: 6px; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,.15); border-radius: 9999px; }
        /* Sentuhan halus untuk kartu & tabel di semua halaman */
        main .rounded-xl.border { box-shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 4px 16px -8px rgba(15, 23, 42, .08); }
        main table thead th { letter-spacing: .02em; }
        main input, main select, main textarea { transition: border-color .15s, box-shadow .15s; }
        .bg-dekor {
            background-image:
                radial-gradient(38rem 38rem at 100% 0%, rgba(90, 132, 242, .13), transparent 70%),
                radial-gradient(34rem 34rem at 30% 110%, rgba(110, 231, 183, .16), transparent 70%),
                radial-gradient(22rem 22rem at 55% 40%, rgba(125, 211, 252, .10), transparent 70%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220'%3E%3Cg fill='none' stroke='%231d3584' stroke-opacity='.07' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M28 18v20M18 28h20'/%3E%3Cg transform='translate(120 34) rotate(35)'%3E%3Crect x='-16' y='-6.5' width='32' height='13' rx='6.5'/%3E%3Cpath d='M0 -6.5v13'/%3E%3C/g%3E%3Cpath d='M62 132c-6-5.5-12-10-12-16a6.5 6.5 0 0 1 12-3.4A6.5 6.5 0 0 1 74 116c0 6-6 10.5-12 16Z'/%3E%3Cpath d='M160 112v14a12 12 0 0 0 24 0v-14M160 112h-3M184 112h3M172 138v10a10 10 0 0 0 20 0v-4'/%3E%3Ccircle cx='192' cy='140' r='4'/%3E%3Cpath d='M118 188v10M113 193h10M200 40v8M196 44h8'/%3E%3C/g%3E%3Cg fill='%231d3584' fill-opacity='.08'%3E%3Ccircle cx='90' cy='80' r='2'/%3E%3Ccircle cx='30' cy='190' r='2'/%3E%3Ccircle cx='205' cy='200' r='1.6'/%3E%3C/g%3E%3C/svg%3E");
            background-size: auto, auto, auto, 220px 220px;
        }
    </style>
</head>
@php
    $activeRole = auth()->check()
        ? strtolower(auth()->user()->role ?? 'admin')
        : session('demo_role', 'admin');

    $namaUser = auth()->check() ? auth()->user()->nama : 'Tamu';
    $inisial = collect(preg_split('/\s+/', trim($namaUser)))
        ->filter()->reject(fn ($k) => str_ends_with($k, '.'))
        ->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('');

    // Nama panggilan: gelar (dr., Dr.) ikut sampai kata pertama tanpa titik
    $panggilan = [];
    foreach (preg_split('/\s+/', trim($namaUser)) as $kata) {
        $panggilan[] = $kata;
        if (! str_ends_with($kata, '.')) break;
    }
    $panggilan = implode(' ', $panggilan);

    $sekarang = now('Asia/Jakarta')->locale('id');
    $jam = (int) $sekarang->format('H');
    $sapaan = match (true) {
        $jam < 11 => 'Selamat pagi',
        $jam < 15 => 'Selamat siang',
        $jam < 18 => 'Selamat sore',
        default   => 'Selamat malam',
    };

    // Ikon menu (heroicons outline, path saja)
    $ikon = [
        'dashboard' => 'M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z',
        'dokter'    => 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z',
        'jadwal'    => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5',
        'pasien'    => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z',
        'daftar'    => 'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z',
        'poli'      => 'M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z',
        'antrean'   => 'M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z',
        'laporan'   => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z',
        'riwayat'   => 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
        'profil'    => 'M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z',
        'setuju'    => 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
    ];

    // Menu per role: [judul grup => [[label, route, pola aktif, ikon], ...]]
    $menu = ['Utama' => [['Dashboard', 'dashboard.index', ['dashboard.*', '*.dashboard'], 'dashboard']]];

    if ($activeRole === 'admin') {
        $menu['Data Master'] = [
            ['Dokter', 'admin.dokter.index', ['admin.dokter.*'], 'dokter'],
            ['Jadwal Dokter', 'jadwal-dokter.index', ['jadwal-dokter.*'], 'jadwal'],
            ['Pasien', 'admin.pasien.index', ['admin.pasien.*'], 'pasien'],
            ['Poli', 'poli.index', ['poli.*'], 'poli'],
        ];
        $menu['Pelayanan'] = [
            ['Daftarkan Berobat', 'admin.pendaftaran.create', ['admin.pendaftaran.*'], 'daftar'],
            ['Antrean', 'antrean.index', ['antrean.*'], 'antrean'],
            ['Laporan', 'laporan.index', ['laporan.*'], 'laporan'],
        ];
    } elseif ($activeRole === 'dokter') {
        $menu['Praktik'] = [
            ['Persetujuan Jadwal', 'dokter.jadwal.index', ['dokter.jadwal.*'], 'setuju'],
            ['Pasien Saya', 'dokter.pasien.index', ['dokter.pasien.*'], 'pasien'],
            ['Laporan', 'laporan.index', ['laporan.*'], 'laporan'],
        ];
    } elseif ($activeRole === 'pasien') {
        $menu['Layanan'] = [
            ['Daftar Berobat', 'pasien.daftar.create', ['pasien.daftar.*'], 'daftar'],
            ['Riwayat Kunjungan', 'pasien.riwayat', ['pasien.riwayat'], 'riwayat'],
        ];
    }

    $menu['Akun'] = [['Profil Saya', 'profil.show', ['profil.*'], 'profil']];
@endphp
<body class="bg-gradient-to-br from-slate-50 via-[#f3f6fc] to-[#eef4f8] text-slate-800 text-sm antialiased font-sans min-h-screen md:flex print:block print:bg-white">

    {{-- Overlay sidebar (mobile) --}}
    <div id="sidebar-overlay" class="fixed inset-0 z-30 bg-slate-900/40 hidden md:hidden" onclick="toggleSidebar(false)"></div>

    {{-- ===== Sidebar ===== --}}
    <aside id="sidebar"
           class="fixed md:sticky top-0 left-0 z-40 h-screen w-64 shrink-0 -translate-x-full md:translate-x-0 transition-transform duration-200
                  bg-gradient-to-b from-[#16296b] via-[#1d3584] to-[#1a2f78] text-white flex flex-col print:hidden">

        {{-- Brand --}}
        <a href="{{ route('dashboard.index') }}" class="flex items-center gap-3 px-6 h-16 border-b border-white/10 shrink-0">
            <span class="drop-shadow-[0_6px_12px_rgba(0,0,0,0.25)]">@include('partials.logo', ['size' => 'w-10 h-10'])</span>
            <div class="leading-tight">
                <div class="text-[17px] font-extrabold tracking-tight">Antri<span class="text-[#8fb0ff]">Nik</span></div>
                <div class="text-[11px] text-indigo-200/80 font-medium">Manajemen Klinik</div>
            </div>
        </a>

        {{-- Hiasan detak jantung samar di sidebar --}}
        <svg class="pointer-events-none absolute bottom-40 left-0 w-full h-24 text-white/[0.06]" viewBox="0 0 256 96" fill="none" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 52h70l10-22 16 46 14-60 12 36h30l8-14 8 14h88" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>

        {{-- Navigasi --}}
        <nav class="sidebar-scroll relative flex-1 overflow-y-auto px-3 py-5 space-y-6">
            @foreach ($menu as $grup => $items)
                <div>
                    <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.14em] text-indigo-300/60">{{ $grup }}</p>
                    <div class="space-y-1">
                        @foreach ($items as [$label, $rute, $pola, $ik])
                            @continue(! Route::has($rute))
                            @php $aktif = request()->routeIs(...$pola); @endphp
                            <a href="{{ route($rute) }}"
                               class="group relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-medium transition
                                      {{ $aktif ? 'bg-white text-[#1d3584] font-semibold shadow-md shadow-black/10' : 'text-indigo-100/85 hover:bg-white/[0.07] hover:text-white' }}">
                                <svg class="w-[18px] h-[18px] shrink-0 {{ $aktif ? 'text-[#3b63d9]' : 'text-indigo-200/70 group-hover:text-white' }}"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon[$ik] }}" />
                                </svg>
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>

        {{-- Kartu bawah --}}
        @if ($activeRole === 'admin' && Route::has('jadwal-dokter.create'))
            <div class="p-4 shrink-0">
                <div class="relative overflow-hidden rounded-2xl bg-white/[0.07] border border-white/10 p-4">
                    <div class="absolute -right-6 -top-6 w-20 h-20 rounded-full bg-[#5a84f2]/30 blur-xl"></div>
                    <p class="relative text-xs font-semibold text-white mb-1">Jadwal praktik</p>
                    <p class="relative text-[11px] text-indigo-200/80 leading-relaxed mb-3">
                        Atur jadwal dokter dan kuota poli dengan cepat.
                    </p>
                    <a href="{{ route('jadwal-dokter.create') }}"
                       class="relative w-full bg-white text-[#1d3584] hover:bg-blue-50 rounded-lg px-3 py-2 text-xs font-semibold flex items-center justify-between transition">
                        <span>Tambah Jadwal</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        @endif
    </aside>

    {{-- ===== Hiasan latar (tema kesehatan) =====
         Dibuat ringan (gradient + gambar pola biasa, tanpa blur/mask) supaya tidak glitch saat zoom/scroll. --}}
    <div class="bg-dekor pointer-events-none fixed inset-0 z-0 print:hidden" aria-hidden="true">
        <svg class="absolute bottom-10 left-0 w-full h-40 text-[#3f63e0]/[0.08]" viewBox="0 0 1200 160" fill="none" preserveAspectRatio="none">
            <path d="M0 90h380l22-46 30 100 28-128 24 74h60l14-24 14 24h628" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/>
        </svg>
    </div>

    {{-- ===== Konten ===== --}}
    <div class="relative z-10 flex-1 flex flex-col min-w-0 min-h-screen">
        <header class="h-16 bg-white/95 border-b border-slate-200/80 px-4 sm:px-8 flex items-center justify-between gap-4 sticky top-0 z-20 print:hidden">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleSidebar(true)"
                        class="md:hidden p-2 -ml-2 rounded-lg text-slate-600 hover:bg-slate-100" aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
                <div class="min-w-0 leading-tight">
                    <p class="text-sm font-bold text-slate-900 truncate">{{ $sapaan }}, {{ $panggilan }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ $sekarang->translatedFormat('l, d F Y') }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3 sm:gap-4">
                @guest
                    @if (Route::has('role.switch'))
                        <div class="flex items-center bg-slate-100 p-0.5 rounded-lg border border-slate-200 text-xs">
                            @foreach (['admin', 'dokter', 'pasien'] as $roleItem)
                                <a href="{{ route('role.switch', $roleItem) }}"
                                   class="px-2.5 py-1 rounded-md {{ $activeRole === $roleItem ? 'bg-white text-[#1d3584] font-semibold shadow-sm' : 'text-slate-600' }}">
                                    {{ ucfirst($roleItem) }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                @endguest

                <a href="{{ Route::has('profil.show') ? route('profil.show') : '#' }}" title="Profil saya"
                   class="flex items-center gap-3 pl-1 pr-2 py-1 rounded-xl hover:bg-slate-100 transition">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[#5a84f2] to-[#1d3584] text-white font-bold text-xs flex items-center justify-center ring-4 ring-blue-50">
                        {{ $inisial ?: 'U' }}
                    </div>
                    <div class="hidden sm:block leading-tight">
                        <div class="text-[13px] font-semibold text-slate-900">{{ $namaUser }}</div>
                        <div class="text-[11px] font-medium text-[#3b63d9]">{{ ucfirst($activeRole) }}</div>
                    </div>
                </a>

                @auth
                    <span class="hidden sm:block w-px h-8 bg-slate-200"></span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Keluar"
                                class="flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-red-600 hover:bg-red-50 rounded-lg px-2.5 py-2 transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                @endauth
            </div>
        </header>

        <main class="flex-1 w-full max-w-[1400px] mx-auto px-4 sm:px-8 py-6 sm:py-8 print:p-0">
            @if (session('success'))
                <div class="flash mb-5 flex items-start gap-3 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
                    <svg class="w-4 h-4 mt-px shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    <span class="flex-1">{{ session('success') }}</span>
                    <button type="button" onclick="this.closest('.flash').remove()" class="opacity-60 hover:opacity-100" aria-label="Tutup">&times;</button>
                </div>
            @endif
            @if (session('error'))
                <div class="flash mb-5 flex items-start gap-3 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-medium">
                    <svg class="w-4 h-4 mt-px shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" /></svg>
                    <span class="flex-1">{{ session('error') }}</span>
                    <button type="button" onclick="this.closest('.flash').remove()" class="opacity-60 hover:opacity-100" aria-label="Tutup">&times;</button>
                </div>
            @endif

            @yield('content')
        </main>

    </div>

    <script>
        function toggleSidebar(buka) {
            document.getElementById('sidebar').classList.toggle('-translate-x-full', !buka);
            document.getElementById('sidebar-overlay').classList.toggle('hidden', !buka);
        }
    </script>
</body>
</html>
