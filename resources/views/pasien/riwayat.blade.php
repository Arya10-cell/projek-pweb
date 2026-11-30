@extends('layouts.klinik')

@section('title', 'Riwayat Kunjungan - AntriNik')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Riwayat Kunjungan</h1>
        <p class="text-xs text-slate-500 mt-1">Semua pendaftaran berobat Anda beserta statusnya</p>
    </div>
    <a href="{{ route('pasien.daftar.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-medium">
        + Daftar Berobat
    </a>
</div>

<div class="bg-white border border-slate-200 rounded-xl p-5">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <h2 class="text-base font-semibold text-slate-900">Daftar Kunjungan</h2>

        <div class="flex items-center bg-slate-100 p-0.5 rounded-lg border border-slate-200 text-xs">
            <a href="{{ route('pasien.riwayat') }}"
               class="px-2.5 py-1 rounded-md {{ $status ? 'text-slate-600' : 'bg-white text-[#1d3584] font-semibold shadow-sm' }}">Semua</a>
            @foreach (\App\Models\Pendaftaran::STATUS as $s)
                <a href="{{ route('pasien.riwayat', ['status' => $s]) }}"
                   class="px-2.5 py-1 rounded-md {{ $status === $s ? 'bg-white text-[#1d3584] font-semibold shadow-sm' : 'text-slate-600' }}">{{ ucfirst($s) }}</a>
            @endforeach
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#edf2fc] text-slate-800 text-xs font-semibold">
                    <th class="py-3 px-4 rounded-l-lg">ID Daftar</th>
                    <th class="py-3 px-4">Tanggal Kunjungan</th>
                    <th class="py-3 px-4">Dokter & Poli</th>
                    <th class="py-3 px-4">Keluhan</th>
                    <th class="py-3 px-4">No. Antrean</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 rounded-r-lg">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($riwayat as $r)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-4 font-semibold text-blue-600 whitespace-nowrap">REG-{{ str_pad($r->id_pendaftaran, 3, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="font-medium text-slate-900">{{ $r->tanggal_kunjungan->translatedFormat('d M Y') }}</div>
                            <div class="text-xs text-slate-500">{{ $r->jadwal?->label_waktu }} WIB</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-medium text-slate-900">{{ $r->jadwal?->dokter?->user?->nama ?? '-' }}</div>
                            <div class="text-xs text-slate-500">{{ $r->jadwal?->poli?->nama_poli ?? '-' }}</div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 max-w-xs">{{ $r->keluhan ?: '-' }}</td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if ($r->antrean)
                                <div class="font-bold text-slate-900">{{ str_pad($r->antrean->nomor_antrean, 3, '0', STR_PAD_LEFT) }}</div>
                                <div class="text-xs text-slate-500">{{ ucfirst($r->antrean->status_antrean) }}</div>
                            @else
                                <span class="text-xs text-slate-400">Belum terbit</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">@include('partials.badge', ['status' => $r->status_pendaftaran])</td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if ($r->bisaDibatalkan())
                                <form method="POST" action="{{ route('pasien.daftar.batal', $r) }}"
                                      onsubmit="return confirm('Batalkan pendaftaran tanggal {{ $r->tanggal_kunjungan->format('d-m-Y') }}?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs font-medium text-red-600 hover:underline">Batalkan</button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-8 text-center text-slate-500">Belum ada riwayat kunjungan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pt-4 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500">
        <span>Menampilkan {{ $riwayat->count() }} dari {{ $riwayat->total() }} kunjungan</span>
        @if ($riwayat->hasPages())
            <div class="flex items-center gap-2">
                @unless ($riwayat->onFirstPage())
                    <a href="{{ $riwayat->previousPageUrl() }}" class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50">Sebelumnya</a>
                @endunless
                <span>Hal. {{ $riwayat->currentPage() }} / {{ $riwayat->lastPage() }}</span>
                @if ($riwayat->hasMorePages())
                    <a href="{{ $riwayat->nextPageUrl() }}" class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50">Berikutnya</a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
