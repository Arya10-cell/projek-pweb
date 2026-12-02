@extends('layouts.app')

@section('title', 'Terbitkan Antrean')

@section('content')
    @php
        // Nama variabel dari AntreanController@create bisa berbeda; ambil yang tersedia.
        $daftar = $pendaftaran ?? $pendaftarans ?? $pendaftaranBelumAntre ?? $belumAntre ?? $daftarPendaftaran ?? collect();
    @endphp

    <div class="max-w-6xl">
        <div class="flex flex-wrap items-start justify-between gap-3 mb-5">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Terbitkan antrean</h1>
                <p class="text-slate-500 mt-1">Pendaftaran berikut belum memiliki nomor antrean. Terbitkan nomornya satu per satu.</p>
            </div>

            <a href="{{ route('antrean.index') }}"
               class="inline-flex items-center gap-1.5 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 rounded-lg px-3.5 py-2 text-xs font-semibold">
                <span aria-hidden="true">&#8249;</span> Kembali
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg bg-emerald-50 text-emerald-800 px-4 py-3" role="status">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-lg bg-red-50 text-red-700 px-4 py-3" role="alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 text-red-700 px-4 py-3" role="alert">{{ $errors->first() }}</div>
        @endif

        @if (count($daftar) === 0)
            <div class="bg-white border border-slate-200 rounded-xl px-6 py-14 text-center">
                <div class="mx-auto mb-3 w-12 h-12 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <p class="font-semibold text-slate-900">Semua pendaftaran sudah memiliki nomor antrean.</p>
                <p class="text-slate-500 mt-1">Pendaftaran baru dari pasien akan muncul di sini.</p>
                <a href="{{ route('antrean.index') }}"
                   class="inline-block mt-4 bg-[#1d3584] hover:bg-[#2d49a3] text-white rounded-lg px-4 py-2 text-xs font-semibold">
                    Lihat daftar antrean
                </a>
            </div>
        @else
            <div class="bg-white border border-slate-200 rounded-xl overflow-x-auto">
                <div class="px-4 py-3 border-b border-slate-100 text-xs text-slate-500">
                    {{ count($daftar) }} pendaftaran menunggu nomor antrean
                </div>

                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Tgl kunjungan</th>
                            <th class="px-4 py-3 font-semibold">Pasien</th>
                            <th class="px-4 py-3 font-semibold">Poli</th>
                            <th class="px-4 py-3 font-semibold">Dokter</th>
                            <th class="px-4 py-3 font-semibold">Keluhan</th>
                            <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($daftar as $p)
                            <tr class="align-top hover:bg-slate-50">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $p->tanggal_kunjungan ? \Illuminate\Support\Carbon::parse($p->tanggal_kunjungan)->format('d M Y') : '-' }}
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    {{ $p->user->nama ?? $p->pasien->nama ?? '-' }}
                                </td>
                                <td class="px-4 py-3">
                                    {{ $p->jadwal->poli->nama_poli ?? $p->poli->nama_poli ?? '-' }}
                                </td>
                                <td class="px-4 py-3">
                                    {{ $p->jadwal->dokter->user->nama ?? $p->dokter->user->nama ?? $p->dokter->nama ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-slate-600 max-w-xs">
                                    {{ $p->keluhan ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <form method="POST" action="{{ route('antrean.store') }}">
                                        @csrf
                                        <input type="hidden" name="id_pendaftaran" value="{{ $p->getKey() }}">
                                        <button type="submit"
                                                class="bg-[#1d3584] hover:bg-[#2d49a3] text-white rounded-lg px-3.5 py-1.5 text-xs font-semibold">
                                            Terbitkan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection