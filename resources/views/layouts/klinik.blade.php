<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AntriNik')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
{{--
    Tampilan disamakan dengan layout AntriNik (branch Wawa).
    Menu milik teman (Dashboard, Jadwal Dokter, Laporan, Antrean, Data Pasien) otomatis
    muncul kalau route-nya sudah ada setelah semua branch digabung.
--}}
<body class="bg-slate-50 text-slate-800 text-sm antialiased flex flex-col md:flex-row min-h-screen">
    @php
        $user = auth()->user();
        $role = strtolower($user->role ?? 'pasien');

        $menu = [
            // [label, nama route, pola aktif, role yang boleh]
            ['Dashboard', 'dashboard.index', 'dashboard.*', ['admin', 'dokter', 'pasien']],
            ['Data Dokter', 'admin.dokter.index', 'admin.dokter.*', ['admin']],
            ['Data Pasien', 'admin.pasien.index', 'admin.pasien.*', ['admin']],
            ['Jadwal Dokter', 'jadwal-dokter.index', 'jadwal-dokter.*', ['admin']],
            ['Antrean', 'antrean.index', 'antrean.*', ['admin', 'dokter']],
            ['Laporan', 'laporan.index', 'laporan.*', ['admin', 'dokter']],
            ['Daftar Berobat', 'pasien.daftar.create', 'pasien.daftar.*', ['pasien']],
            ['Riwayat Kunjungan', 'pasien.riwayat', 'pasien.riwayat', ['pasien']],
        ];

        $inisial = collect(explode(' ', trim($user->nama ?? '')))
            ->filter()->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->join('');
    @endphp

    <aside class="w-full md:w-60 bg-[#1d3584] text-white flex flex-col justify-between p-4 shrink-0 md:sticky md:top-0 md:h-screen">
        <div>
            <a href="{{ Route::has('dashboard.index') ? route('dashboard.index') : url('/') }}" class="flex items-center gap-3 px-2 pt-1 pb-6">
                <div class="w-9 h-9 bg-white/15 rounded-lg flex items-center justify-center font-bold text-base">A</div>
                <div>
                    <div class="text-lg font-bold leading-tight">AntriNik</div>
                    <div class="text-[11px] text-indigo-200">Manajemen Klinik</div>
                </div>
            </a>

            <nav class="space-y-1.5">
                @foreach ($menu as [$label, $nama, $pola, $roles])
                    @if (in_array($role, $roles, true) && Route::has($nama))
                        <a href="{{ route($nama) }}"
                           class="block px-3.5 py-2.5 rounded-lg font-medium transition {{ request()->routeIs($pola) ? 'bg-[#5a84f2] text-white font-semibold' : 'text-indigo-100 hover:bg-white/10' }}">
                            {{ $label }}
                        </a>
                    @endif
                @endforeach
            </nav>
        </div>

        @if ($role === 'pasien')
            <div class="hidden md:block bg-[#2d49a3] rounded-xl p-4 mt-6">
                <p class="text-xs text-indigo-100 leading-relaxed mb-3">Mau periksa? Daftar berobat sesuai jadwal dokter yang tersedia.</p>
                <a href="{{ route('pasien.daftar.create') }}"
                   class="w-full bg-white text-[#1d3584] hover:bg-blue-50 rounded-lg px-3 py-2 text-xs font-semibold flex items-center justify-between">
                    <span>Daftar Berobat</span><span>&#8250;</span>
                </a>
            </div>
        @elseif ($role === 'admin')
            <div class="hidden md:block bg-[#2d49a3] rounded-xl p-4 mt-6">
                <p class="text-xs text-indigo-100 leading-relaxed mb-3">Tambahkan dokter baru beserta akun loginnya.</p>
                <a href="{{ route('admin.dokter.create') }}"
                   class="w-full bg-white text-[#1d3584] hover:bg-blue-50 rounded-lg px-3 py-2 text-xs font-semibold flex items-center justify-between">
                    <span>Tambah Dokter</span><span>&#8250;</span>
                </a>
            </div>
        @endif
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 px-6 py-3 flex flex-wrap items-center justify-between gap-4 sticky top-0 z-10">
            <div class="text-xs text-slate-500">@yield('breadcrumb')</div>

            <div class="flex flex-wrap items-center gap-4">
                <span class="hidden sm:inline text-xs font-medium text-slate-600">{{ now()->translatedFormat('d M Y') }}</span>

                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full bg-blue-100 text-[#1d3584] font-bold text-xs flex items-center justify-center">{{ $inisial ?: 'U' }}</div>
                    <div class="leading-tight">
                        <div class="text-xs font-semibold text-slate-900">{{ $user->nama ?? '-' }}</div>
                        <div class="text-[11px] text-slate-500">{{ ucfirst($role) }}</div>
                    </div>
                </div>

                @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 border border-slate-200 rounded-lg text-xs text-slate-600 hover:bg-slate-50">Keluar</button>
                    </form>
                @endif
            </div>
        </header>

        <main class="p-6">
            @if (session('success'))
                <div class="mb-5 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-800 text-xs font-medium">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-5 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs font-medium">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
