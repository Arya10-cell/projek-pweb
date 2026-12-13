@extends('layouts.app')

@section('title', 'Detail Antrean - AntriNik')

@section('content')
@php
    $status = $antrean->status_antrean;
    $gaya = [
        'menunggu'  => ['bg-amber-50 text-amber-700 ring-amber-200', 'from-amber-400 to-orange-500', 'Pasien menunggu giliran dipanggil.'],
        'dipanggil' => ['bg-sky-50 text-sky-700 ring-sky-200', 'from-sky-500 to-blue-600', 'Pasien sedang dipanggil / diperiksa.'],
        'selesai'   => ['bg-emerald-50 text-emerald-700 ring-emerald-200', 'from-emerald-500 to-teal-600', 'Pemeriksaan sudah selesai.'],
        'dilewati'  => ['bg-red-50 text-red-700 ring-red-200', 'from-rose-500 to-red-600', 'Antrean dibatalkan / dilewati.'],
    ][$status] ?? ['bg-slate-50 text-slate-700 ring-slate-200', 'from-slate-500 to-slate-600', ''];
    [$badge, $gradien, $keterangan] = $gaya;

    $tanggal = $antrean->tanggal_antrean->locale('id')->translatedFormat('l, d F Y');
    $jam = substr($antrean->jam_mulai, 0, 5) . ' - ' . substr($antrean->jam_selesai, 0, 5) . ' WIB';

    $ikon = [
        'pasien' => 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z',
        'telp'   => 'M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z',
        'poli'   => 'M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z',
        'dokter' => 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z',
        'tgl'    => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5',
        'jam'    => 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
    ];

    $info = [
        ['Pasien', $antrean->nama_pasien, 'pasien'],
        ['No. telepon', $antrean->telepon_pasien ?: '-', 'telp'],
        ['Poli', $antrean->nama_poli, 'poli'],
        ['Dokter', $antrean->nama_dokter, 'dokter'],
        ['Tanggal kunjungan', $tanggal, 'tgl'],
        ['Jam praktik', $jam, 'jam'],
    ];
@endphp

{{-- Header --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Detail Antrean</h1>
        <p class="text-xs text-slate-500 mt-1">Informasi pasien, jadwal, dan keluhan untuk antrean ini.</p>
    </div>
    <a href="{{ route('antrean.index') }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition">
        <span>&#8249;</span> Kembali ke daftar antrean
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

    {{-- ===== Kartu nomor antrean ===== --}}
    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="relative bg-gradient-to-br {{ $gradien }} px-6 pt-6 pb-8 text-white text-center">
            <svg class="absolute inset-x-0 bottom-2 w-full h-8 text-white/25" viewBox="0 0 400 40" fill="none" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 24h140l10-14 14 26 12-32 10 20h28l6-8 6 8h174" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/>
            </svg>
            <p class="relative text-[11px] font-bold uppercase tracking-[0.18em] text-white/80">Nomor Antrean</p>
            <p class="relative text-7xl font-extrabold leading-none mt-3 tracking-tight">
                {{ str_pad($antrean->nomor_antrean, 3, '0', STR_PAD_LEFT) }}
            </p>
            <p class="relative text-xs font-medium text-white/85 mt-3">{{ $antrean->nama_poli }}</p>
        </div>

        <div class="px-6 py-5 text-center border-b border-dashed border-slate-200">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold ring-1 {{ $badge }}">
                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>{{ ucfirst($status) }}
            </span>
            <p class="text-xs text-slate-500 mt-2">{{ $keterangan }}</p>
        </div>

        {{-- Aksi --}}
        @if (in_array($status, ['menunggu', 'dipanggil']))
            <div class="p-5 space-y-2">
                @if ($status === 'menunggu')
                    <form action="{{ route('antrean.panggil', $antrean->id_antrean) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="w-full px-4 py-2.5 text-xs font-semibold text-white bg-sky-600 hover:bg-sky-700 rounded-lg transition">
                            Panggil pasien
                        </button>
                    </form>
                @endif

                @if ($status === 'dipanggil')
                    <form action="{{ route('antrean.status', $antrean->id_antrean) }}" method="POST">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="selesai">
                        <button class="w-full px-4 py-2.5 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg transition">
                            Tandai selesai
                        </button>
                    </form>
                @endif

                <form action="{{ route('antrean.status', $antrean->id_antrean) }}" method="POST"
                      onsubmit="return confirm('Batalkan antrean nomor {{ $antrean->nomor_antrean }}?')">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="dilewati">
                    <button class="w-full px-4 py-2.5 text-xs font-semibold text-red-600 border border-red-200 hover:bg-red-50 rounded-lg transition">
                        Batalkan antrean
                    </button>
                </form>
            </div>
        @endif
    </div>

    {{-- ===== Informasi & keluhan ===== --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white border border-slate-200 rounded-xl">
            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="font-semibold text-slate-900">Informasi kunjungan</h2>
            </div>
            <dl class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5">
                @foreach ($info as [$label, $nilai, $ik])
                    <div class="flex gap-3">
                        <div class="w-9 h-9 rounded-lg bg-blue-50 text-[#3b63d9] flex items-center justify-center shrink-0">
                            <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon[$ik] }}" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <dt class="text-[11px] text-slate-500">{{ $label }}</dt>
                            <dd class="text-sm font-semibold text-slate-900 break-words">{{ $nilai }}</dd>
                        </div>
                    </div>
                @endforeach
            </dl>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-rose-50 text-rose-500 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                    </svg>
                </div>
                <h2 class="font-semibold text-slate-900">Keluhan pasien</h2>
            </div>
            <div class="p-6">
                @if (filled($antrean->keluhan))
                    <p class="text-sm leading-relaxed text-slate-700 bg-slate-50 border border-slate-100 rounded-lg px-4 py-3">{!! nl2br(e($antrean->keluhan)) !!}</p>
                @else
                    <p class="text-sm text-slate-400 italic">Tidak ada keluhan yang dicatat.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
