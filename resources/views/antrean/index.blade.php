@extends('layouts.app')
@section('title', 'Antrean')

@section('content')
@php
    $badge = [
        'menunggu'  => 'bg-amber-100 text-amber-700',
        'dipanggil' => 'bg-sky-100 text-sky-700',
        'selesai'   => 'bg-emerald-100 text-emerald-700',
        'dilewati'  => 'bg-red-100 text-red-700',
    ];
    $input = 'w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-blue-600';
@endphp

<div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-bold text-slate-900">Antrean Pasien</h1>
    <a href="{{ route('antrean.create') }}"
       class="bg-[#1d3584] hover:bg-[#162a6b] text-white text-sm font-semibold rounded-lg px-4 py-2 transition">
        + Terbitkan Antrean
    </a>
</div>

{{-- Sedang dipanggil --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
    @forelse ($dipanggil as $d)
        <div class="bg-white border border-sky-200 rounded-xl p-4">
            <div class="text-xs text-slate-500">Sedang dipanggil &middot; {{ $d->nama_poli }}</div>
            <div class="text-3xl font-bold text-[#1d3584] my-1">{{ $d->nomor_antrean }}</div>
            <div class="text-sm text-slate-700">{{ $d->nama_pasien }}</div>
        </div>
    @empty
        <div class="col-span-full text-slate-500 bg-white border border-slate-200 rounded-xl px-4 py-3">
            Belum ada antrean yang sedang dipanggil.
        </div>
    @endforelse
</div>

{{-- Filter --}}
<div class="bg-white border border-slate-200 rounded-xl p-4 mb-4">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Tanggal</label>
            <input type="date" name="tanggal" value="{{ $tanggal }}" class="{{ $input }}">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Poli</label>
            <select name="poli" class="{{ $input }}">
                <option value="">Semua poli</option>
                @foreach ($daftarPoli as $p)
                    <option value="{{ $p->id_poli }}" @selected(request('poli') == $p->id_poli)>{{ $p->nama_poli }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
            <select name="status" class="{{ $input }}">
                <option value="">Semua status</option>
                @foreach (['menunggu', 'dipanggil', 'selesai', 'dilewati'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <button class="border border-slate-300 hover:bg-slate-50 text-slate-700 text-sm font-semibold rounded-lg px-4 py-2 transition">
            Terapkan
        </button>
    </form>
</div>

{{-- Panggil berikutnya --}}
<div class="bg-white border border-slate-200 rounded-xl p-4 mb-4">
    <form action="{{ route('antrean.panggil-berikutnya') }}" method="POST"
          class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
        @csrf
        <div class="md:col-span-3">
            <label class="block text-xs font-medium text-slate-600 mb-1">Panggil nomor berikutnya (hari ini)</label>
            <select name="id_poli" class="{{ $input }}" required>
                <option value="">Pilih poli...</option>
                @foreach ($daftarPoli as $p)
                    <option value="{{ $p->id_poli }}">{{ $p->nama_poli }}</option>
                @endforeach
            </select>
        </div>
        <button class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg px-4 py-2 transition">
            Panggil Berikutnya
        </button>
    </form>
</div>

{{-- Tabel --}}
<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">No. Antrean</th>
                    <th class="px-4 py-3">Pasien</th>
                    <th class="px-4 py-3">Poli</th>
                    <th class="px-4 py-3">Dokter</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($antrean as $item)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-bold text-lg">{{ $item->nomor_antrean }}</td>
                        <td class="px-4 py-3">{{ $item->nama_pasien }}</td>
                        <td class="px-4 py-3">{{ $item->nama_poli }}</td>
                        <td class="px-4 py-3">{{ $item->nama_dokter }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badge[$item->status_antrean] ?? 'bg-slate-100 text-slate-600' }}">
                                {{ ucfirst($item->status_antrean) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="{{ route('antrean.show', $item->id_antrean) }}"
                                   class="border border-blue-200 text-blue-700 hover:bg-blue-50 text-xs font-semibold rounded-md px-2.5 py-1">Detail</a>

                                @if ($item->status_antrean === 'menunggu')
                                    <form action="{{ route('antrean.panggil', $item->id_antrean) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold rounded-md px-2.5 py-1">Panggil</button>
                                    </form>
                                @endif

                                @if ($item->status_antrean === 'dipanggil')
                                    <form action="{{ route('antrean.status', $item->id_antrean) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="selesai">
                                        <button class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-md px-2.5 py-1">Selesai</button>
                                    </form>
                                @endif

                                @if (in_array($item->status_antrean, ['menunggu', 'dipanggil']))
                                    <form action="{{ route('antrean.status', $item->id_antrean) }}" method="POST"
                                          onsubmit="return confirm('Batalkan antrean nomor {{ $item->nomor_antrean }}?')">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="dilewati">
                                        <button class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-md px-2.5 py-1">Batal</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-slate-500 py-8">Tidak ada antrean pada tanggal ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $antrean->links() }}</div>
@endsection