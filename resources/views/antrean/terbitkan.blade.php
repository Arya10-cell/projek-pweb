@extends('layouts.app')

@section('title', 'Terbitkan Antrean - AntriNik')

@section('content')
{{-- Header --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Terbitkan Antrean</h1>
        <p class="text-xs text-slate-500 mt-1">Pendaftaran berikut belum memiliki nomor antrean.</p>
    </div>

    <a href="{{ route('antrean.index') }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold transition">
        <span>&#8249;</span> Kembali
    </a>
</div>

{{-- Flash message --}}
@if (session('success'))
    <div class="mb-5 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-800 text-xs font-medium">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="mb-5 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs font-medium">{{ session('error') }}</div>
@endif

{{-- Kartu tabel --}}
<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="text-base font-semibold text-slate-900">Menunggu Nomor Antrean</h2>
        <span class="text-[11px] font-semibold text-amber-700 bg-amber-50 border border-amber-200 rounded-full px-2.5 py-0.5">
            {{ count($pendaftarans) }} pendaftaran
        </span>
    </div>

    @if (count($pendaftarans) > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-500">
                        <th class="px-6 py-3 font-semibold">Tgl Kunjungan</th>
                        <th class="px-6 py-3 font-semibold">Pasien</th>
                        <th class="px-6 py-3 font-semibold">Poli</th>
                        <th class="px-6 py-3 font-semibold">Dokter</th>
                        <th class="px-6 py-3 font-semibold">Keluhan</th>
                        <th class="px-6 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($pendaftarans as $p)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-3.5 whitespace-nowrap text-slate-800">
                                {{ \Carbon\Carbon::parse($p->tanggal_kunjungan)->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-6 py-3.5 font-medium text-slate-900">{{ $p->pasien->nama ?? '-' }}</td>
                            <td class="px-6 py-3.5 text-slate-700">{{ $p->jadwal->poli->nama_poli ?? '-' }}</td>
                            <td class="px-6 py-3.5 text-slate-700">{{ $p->jadwal->dokter->nama ?? '-' }}</td>
                            <td class="px-6 py-3.5 text-slate-600 max-w-xs truncate">{{ $p->keluhan ?? '-' }}</td>
                            <td class="px-6 py-3.5 text-right">
                                <form method="POST" action="{{ route('antrean.terbitkan', $p) }}">
                                    @csrf
                                    <button type="submit"
                                            class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold transition">
                                        Terbitkan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        {{-- Kondisi kosong --}}
        <div class="px-6 py-14 text-center">
            <div class="mx-auto w-12 h-12 rounded-full bg-green-50 text-green-600 flex items-center justify-center text-xl mb-3">&#10003;</div>
            <p class="text-sm font-semibold text-slate-800">Semua pendaftaran sudah memiliki nomor antrean.</p>
            <p class="text-xs text-slate-500 mt-1">Tidak ada yang perlu diterbitkan saat ini.</p>
            <a href="{{ route('antrean.index') }}"
               class="inline-block mt-4 px-4 py-2 border border-slate-200 rounded-lg text-xs text-slate-600 hover:bg-slate-50">
                Kembali ke Antrean
            </a>
        </div>
    @endif
</div>
@endsection