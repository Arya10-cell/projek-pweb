@extends('layouts.app')

@section('title', 'Terbitkan Antrean - AntriNik')

@section('content')
<div>

    {{-- Header --}}
    <div class="mb-6">
        <a href="{{ route('antrean.index') }}" class="text-xs text-slate-500 hover:text-[#1d3584]">&#8249; Kembali ke antrean</a>
        <h1 class="text-2xl font-bold text-slate-900 mt-2">Terbitkan Antrean</h1>
        <p class="text-slate-500 mt-1">Pilih pendaftaran yang belum memiliki nomor antrean.</p>
    </div>

    @if (session('success'))
        <div class="mb-5 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-800 text-xs font-medium">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="mb-5 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs font-medium">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="mb-5 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-xl">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">Pendaftaran menunggu nomor</h2>
            <span class="text-xs text-slate-500">{{ count($pendaftaran) }} pendaftaran</span>
        </div>

        @if (count($pendaftaran))
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50 text-xs font-semibold text-slate-600">
                            <th class="px-6 py-3">Tgl kunjungan</th>
                            <th class="px-6 py-3">Pasien</th>
                            <th class="px-6 py-3">Poli</th>
                            <th class="px-6 py-3">Dokter</th>
                            <th class="px-6 py-3">Keluhan</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($pendaftaran as $p)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-3.5 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($p->tanggal_kunjungan)->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-6 py-3.5 font-medium text-slate-900">{{ $p->pasien->nama ?? '-' }}</td>
                                <td class="px-6 py-3.5">{{ $p->poli->nama_poli ?? '-' }}</td>
                                <td class="px-6 py-3.5">{{ $p->dokter->nama ?? '-' }}</td>
                                <td class="px-6 py-3.5 text-slate-600 max-w-xs truncate" title="{{ $p->keluhan }}">{{ $p->keluhan ?: '-' }}</td>
                                <td class="px-6 py-3.5 text-right">
                                    <form method="POST" action="{{ route('antrean.store') }}">
                                        @csrf
                                        <input type="hidden" name="pendaftaran_id" value="{{ $p->id_pendaftaran }}">
                                        <button type="submit"
                                                class="px-3 py-1.5 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg">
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
            <div class="px-6 py-12 text-center">
                <p class="font-medium text-slate-900">Semua pendaftaran sudah memiliki nomor antrean.</p>
                <p class="text-slate-500 text-xs mt-1">Pendaftaran baru dari pasien akan muncul di sini.</p>
                <a href="{{ route('antrean.index') }}"
                   class="inline-block mt-4 px-4 py-2 text-xs font-semibold text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">
                    Kembali ke antrean
                </a>
            </div>
        @endif
    </div>
</div>
@endsection