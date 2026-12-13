@extends('layouts.app')

@section('title', 'Pasien Saya - AntriNik')

@section('content')
    <div class="max-w-6xl">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-5">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Pasien saya</h1>
                <p class="text-slate-500 mt-1">Pasien yang mendaftar ke jadwal praktik Anda, beserta keluhannya.</p>
            </div>

            <form method="GET" action="{{ route('dokter.pasien.index') }}" class="flex items-center gap-2">
                <label for="tanggal" class="text-xs font-semibold text-slate-700">Tanggal kunjungan</label>
                <input type="date" id="tanggal" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()"
                       class="px-3 py-1.5 border border-slate-200 rounded-lg text-xs bg-white text-slate-700 outline-none focus:border-blue-600">
                @if ($tanggal !== today()->toDateString())
                    <a href="{{ route('dokter.pasien.index') }}"
                       class="px-3 py-1.5 border border-slate-200 rounded-lg text-xs font-medium text-slate-700 hover:bg-slate-50">
                        Hari ini
                    </a>
                @endif
            </form>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-xs text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">No. antrean</th>
                        <th class="px-4 py-3 font-semibold">Pasien</th>
                        <th class="px-4 py-3 font-semibold">Poli &amp; jam</th>
                        <th class="px-4 py-3 font-semibold">Keluhan</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($daftarPasien as $p)
                        <tr class="align-top hover:bg-slate-50">
                            <td class="px-4 py-3 font-semibold text-blue-600 whitespace-nowrap">
                                {{ $p->antrean->nomor_antrean ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-900">{{ $p->user->nama ?? '-' }}</div>
                                <div class="text-xs text-slate-500">{{ $p->user->jenis_kelamin ?? '' }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="text-slate-900">{{ $p->jadwal->poli->nama_poli ?? '-' }}</div>
                                <div class="text-xs text-slate-500">
                                    {{ substr($p->jadwal->jam_mulai ?? '', 0, 5) }} - {{ substr($p->jadwal->jam_selesai ?? '', 0, 5) }} WIB
                                </div>
                            </td>
                            <td class="px-4 py-3 text-slate-700 max-w-md whitespace-pre-line">{{ $p->keluhan ?: '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @include('partials.badge', ['status' => $p->status_pendaftaran])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-slate-500">
                                Belum ada pasien yang mendaftar untuk tanggal {{ \Carbon\Carbon::parse($tanggal)->format('d M Y') }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-3 text-xs text-slate-500">
            Menampilkan {{ $daftarPasien->count() }} pasien
        </div>
    </div>
@endsection
