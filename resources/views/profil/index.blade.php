@extends('layouts.app')

@section('title', 'Profil Saya - AntriNik')

@section('content')
@php
    $inisial = collect(preg_split('/\s+/', trim($user->nama)))
        ->filter()->reject(fn ($k) => str_ends_with($k, '.'))
        ->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('') ?: 'U';

    $warnaRole = [
        'admin'  => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
        'dokter' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'pasien' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
    ][$user->role] ?? 'bg-slate-50 text-slate-700 ring-slate-200';

    $kodeId = ['admin' => 'ADM', 'dokter' => 'DKT', 'pasien' => 'PSN'][$user->role] ?? 'USR';
    $nomorId = $user->role === 'dokter' && $user->dokter ? $user->dokter->id_dokter : $user->id_user;

    $input = 'w-full border rounded-lg px-3 py-2.5 text-sm bg-white outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100';
    $eProfil = $errors->profil;
    $ePass = $errors->password;
@endphp

<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Profil Saya</h1>
    <p class="text-xs text-slate-500 mt-1">Lihat identitas akun, perbarui data diri, dan ganti password.</p>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">

    {{-- ===== Kartu identitas ===== --}}
    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden xl:sticky xl:top-24">
        <div class="relative h-24 bg-gradient-to-br from-[#1d3584] via-[#3f63e0] to-[#5a84f2]">
            <svg class="absolute inset-x-0 bottom-3 w-full h-10 text-white/25" viewBox="0 0 400 40" fill="none" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 24h140l10-14 14 26 12-32 10 20h28l6-8 6 8h174" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/>
            </svg>
        </div>

        <div class="px-6 pb-6 -mt-10 relative">
            <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-[#5a84f2] to-[#1d3584] text-white text-2xl font-extrabold flex items-center justify-center ring-4 ring-white shadow-lg">
                {{ $inisial }}
            </div>

            <h2 class="mt-4 text-lg font-bold text-slate-900">{{ $user->nama }}</h2>
            <div class="mt-1.5 flex flex-wrap items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold ring-1 {{ $warnaRole }}">{{ ucfirst($user->role) }}</span>
                <span class="text-xs font-semibold text-blue-600">{{ $kodeId }}-{{ str_pad($nomorId, 3, '0', STR_PAD_LEFT) }}</span>
            </div>

            <dl class="mt-5 space-y-3.5 text-[13px]">
                @php
                    $baris = [
                        ['Email', $user->email, 'M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75'],
                        ['No. telepon', $user->no_telepon ?: '-', 'M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z'],
                        ['Jenis kelamin', $user->jenis_kelamin ?: '-', 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z'],
                        ['Alamat', $user->alamat ?: '-', 'M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z'],
                        ['Bergabung', $user->created_at ? $user->created_at->locale('id')->translatedFormat('d F Y') : '-', 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5'],
                    ];
                @endphp
                @foreach ($baris as [$label, $nilai, $ik])
                    <div class="flex gap-3">
                        <svg class="w-4 h-4 mt-0.5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ik }}" />
                        </svg>
                        <div class="min-w-0">
                            <dt class="text-[11px] text-slate-500">{{ $label }}</dt>
                            <dd class="font-medium text-slate-800 break-words">{{ $nilai }}</dd>
                        </div>
                    </div>
                @endforeach
            </dl>

            {{-- Info khusus dokter --}}
            @if ($user->role === 'dokter' && $user->dokter)
                <div class="mt-5 p-4 rounded-xl bg-sky-50/70 border border-sky-100">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-sky-700/80 mb-2">Data praktik</p>
                    <div class="flex items-center justify-between text-[13px]">
                        <span class="text-slate-600">Spesialisasi</span>
                        <span class="font-semibold text-slate-900">{{ $user->dokter->spesialisasi }}</span>
                    </div>
                    <div class="flex items-center justify-between text-[13px] mt-1.5">
                        <span class="text-slate-600">Status</span>
                        @include('partials.badge', ['status' => $user->dokter->status])
                    </div>
                    <p class="text-[11px] text-slate-500 mt-2.5">Spesialisasi dan status diatur oleh admin.</p>
                </div>
            @endif

            {{-- Ringkasan --}}
            @if (! empty($ringkasan))
                <div class="mt-5 grid grid-cols-2 gap-3">
                    @foreach ($ringkasan as $label => $angka)
                        <div class="rounded-xl border border-slate-200 bg-slate-50/60 px-3 py-3 text-center">
                            <div class="text-xl font-extrabold text-[#1d3584]">{{ $angka }}</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">{{ $label }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="xl:col-span-2 space-y-6">

        {{-- ===== Form data diri ===== --}}
        <form method="POST" action="{{ route('profil.update') }}" class="bg-white border border-slate-200 rounded-xl">
            @csrf
            @method('PUT')

            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="font-semibold text-slate-900">Data diri</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pastikan data kontak selalu terbaru.</p>
            </div>

            @if ($eProfil->any())
                <div class="mx-6 mt-5 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs">
                    <p class="font-semibold mb-1">Profil belum bisa disimpan:</p>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach ($eProfil->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama lengkap</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required
                           class="{{ $input }} {{ $eProfil->has('nama') ? 'border-red-400' : 'border-slate-200' }}">
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="{{ $input }} {{ $eProfil->has('email') ? 'border-red-400' : 'border-slate-200' }}">
                </div>

                <div>
                    <label for="no_telepon" class="block text-xs font-semibold text-slate-700 mb-1.5">No. telepon</label>
                    <input type="text" id="no_telepon" name="no_telepon" inputmode="numeric" pattern="[0-9]{9,15}" maxlength="15"
                            title="Hanya angka, 9 sampai 15 digit"
                           oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                           value="{{ old('no_telepon', $user->no_telepon) }}"
                           class="{{ $input }} {{ $eProfil->has('no_telepon') ? 'border-red-400' : 'border-slate-200' }}">
                    @if ($eProfil->has('no_telepon')) <p class="text-xs text-red-600 mt-1">{{ $eProfil->first('no_telepon') }}</p> @endif
                </div>

                <div class="sm:col-span-2">
                    <span class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis kelamin</span>
                    @php $jk = old('jenis_kelamin', $user->jenis_kelamin); @endphp
                    <div class="grid grid-cols-2 gap-3 max-w-sm">
                        @foreach (['Laki-laki', 'Perempuan'] as $opsi)
                            <label class="flex items-center gap-2.5 border rounded-lg px-3 py-2.5 cursor-pointer transition
                                          has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50 border-slate-200 hover:bg-slate-50">
                                <input type="radio" name="jenis_kelamin" value="{{ $opsi }}" {{ $jk === $opsi ? 'checked' : '' }} class="accent-[#1d3584]">
                                <span class="text-sm">{{ $opsi }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3"
                              class="{{ $input }} resize-y {{ $eProfil->has('alamat') ? 'border-red-400' : 'border-slate-200' }}">{{ old('alamat', $user->alamat) }}</textarea>
                </div>

                <div>
                    <span class="block text-xs font-semibold text-slate-700 mb-1.5">Role</span>
                    <div class="px-3 py-2.5 rounded-lg border border-dashed border-slate-200 bg-slate-50 text-sm text-slate-500">
                        {{ ucfirst($user->role) }} <span class="text-[11px]">(tidak bisa diubah)</span>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 rounded-b-xl flex justify-end">
                <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg">
                    Simpan perubahan
                </button>
            </div>
        </form>

        {{-- ===== Form ganti password ===== --}}
        <form method="POST" action="{{ route('profil.password') }}" class="bg-white border border-slate-200 rounded-xl" id="form-password">
            @csrf
            @method('PUT')

            <div class="px-6 py-4 border-b border-slate-200 flex items-start gap-3">
                <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-semibold text-slate-900">Ganti password</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Minimal 8 karakter, berisi huruf dan angka.</p>
                </div>
            </div>

            @if ($ePass->any())
                <div class="mx-6 mt-5 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs">
                    <p class="font-semibold mb-1">Password belum bisa diganti:</p>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach ($ePass->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                @foreach ([
                    ['password_lama', 'Password lama', 'current-password', 'sm:col-span-2 sm:max-w-[calc(50%-0.625rem)]'],
                    ['password', 'Password baru', 'new-password', ''],
                    ['password_confirmation', 'Ulangi password baru', 'new-password', ''],
                ] as [$nama, $label, $auto, $kelas])
                    <div class="{{ $kelas }}">
                        <label for="{{ $nama }}" class="block text-xs font-semibold text-slate-700 mb-1.5">{{ $label }}</label>
                        <div class="relative">
                            <input type="password" id="{{ $nama }}" name="{{ $nama }}" autocomplete="{{ $auto }}" required
                                   class="{{ $input }} pr-10 {{ $ePass->has($nama) ? 'border-red-400' : 'border-slate-200' }}">
                            <button type="button" data-toggle="{{ $nama }}" tabindex="-1"
                                    class="absolute inset-y-0 right-0 px-3 text-slate-400 hover:text-slate-600" aria-label="Tampilkan password">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </button>
                        </div>
                        @if ($nama === 'password')
                            <div class="mt-2 flex gap-1" id="bar-kekuatan">
                                @for ($i = 0; $i < 4; $i++) <span class="h-1 flex-1 rounded-full bg-slate-200 transition-colors"></span> @endfor
                            </div>
                            <p id="teks-kekuatan" class="text-[11px] text-slate-500 mt-1">&nbsp;</p>
                        @endif
                        @if ($nama === 'password_confirmation')
                            <p id="teks-cocok" class="text-[11px] mt-1">&nbsp;</p>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 rounded-b-xl flex justify-end">
                <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg">
                    Ganti password
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        // Tampilkan / sembunyikan password
        document.querySelectorAll('[data-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const input = document.getElementById(btn.dataset.toggle);
                input.type = input.type === 'password' ? 'text' : 'password';
                btn.classList.toggle('text-blue-600', input.type === 'text');
            });
        });

        // Indikator kekuatan password
        const baru = document.getElementById('password');
        const ulang = document.getElementById('password_confirmation');
        const bar = document.querySelectorAll('#bar-kekuatan span');
        const teks = document.getElementById('teks-kekuatan');
        const cocok = document.getElementById('teks-cocok');
        const level = [
            ['Terlalu lemah', 'bg-red-500', 'text-red-600'],
            ['Lemah', 'bg-orange-500', 'text-orange-600'],
            ['Cukup', 'bg-amber-500', 'text-amber-600'],
            ['Kuat', 'bg-emerald-500', 'text-emerald-600'],
        ];

        function nilai(p) {
            let skor = 0;
            if (p.length >= 8) skor++;
            if (/[a-zA-Z]/.test(p) && /\d/.test(p)) skor++;
            if (/[A-Z]/.test(p) && /[a-z]/.test(p)) skor++;
            if (/[^A-Za-z0-9]/.test(p) || p.length >= 12) skor++;
            return skor;
        }

        function perbarui() {
            const p = baru.value;
            const s = p ? Math.max(1, nilai(p)) : 0;
            bar.forEach(function (el, i) {
                el.className = 'h-1 flex-1 rounded-full transition-colors ' + (i < s ? level[s - 1][1] : 'bg-slate-200');
            });
            teks.className = 'text-[11px] mt-1 ' + (s ? level[s - 1][2] : 'text-slate-500');
            teks.innerHTML = s ? level[s - 1][0] : '&nbsp;';

            if (!ulang.value) { cocok.innerHTML = '&nbsp;'; return; }
            const sama = ulang.value === p;
            cocok.textContent = sama ? 'Password cocok.' : 'Password belum cocok.';
            cocok.className = 'text-[11px] mt-1 ' + (sama ? 'text-emerald-600' : 'text-red-600');
        }

        baru.addEventListener('input', perbarui);
        ulang.addEventListener('input', perbarui);
    })();
</script>
@endsection
