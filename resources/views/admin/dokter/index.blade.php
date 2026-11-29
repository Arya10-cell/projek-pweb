@extends('layouts.klinik')

@section('title', 'Data Dokter - AntriNik')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Data Dokter</h1>
        <p class="text-xs text-slate-500 mt-1">Kelola data dokter dan akun login dokter</p>
    </div>
    <a href="{{ route('admin.dokter.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-medium">
        + Tambah Dokter
    </a>
</div>

<div class="bg-white border border-slate-200 rounded-xl p-5">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <h2 class="text-base font-semibold text-slate-900">Daftar Dokter</h2>

        <form action="{{ route('admin.dokter.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, spesialisasi"
                   class="w-56 px-3 py-1.5 border border-slate-200 rounded-lg text-xs bg-white outline-none focus:border-blue-600">
            <select name="status" onchange="this.form.submit()" class="px-3 py-1.5 border border-slate-200 rounded-lg text-xs bg-white text-slate-700">
                <option value="">Semua Status</option>
                <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
            </select>
            <button type="submit" class="px-3.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-medium">Cari</button>
            @if (request('q') || request('status'))
                <a href="{{ route('admin.dokter.index') }}" class="px-3 py-1.5 border border-slate-200 rounded-lg text-xs text-slate-600 hover:bg-slate-50">Reset</a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#edf2fc] text-slate-800 text-xs font-semibold">
                    <th class="py-3 px-4 rounded-l-lg">ID Dokter</th>
                    <th class="py-3 px-4">Nama Dokter</th>
                    <th class="py-3 px-4">Kontak</th>
                    <th class="py-3 px-4">Jenis Kelamin</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 rounded-r-lg">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($daftarDokter as $d)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-4 font-semibold text-blue-600 whitespace-nowrap">DKT-{{ str_pad($d->id_dokter, 3, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-3.5 px-4">
                            <div class="font-medium text-slate-900">{{ $d->user->nama }}</div>
                            <div class="text-xs text-slate-500">{{ $d->spesialisasi }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="text-slate-700">{{ $d->user->email }}</div>
                            <div class="text-xs text-slate-500">{{ $d->user->no_telepon ?? '-' }}</div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700">{{ $d->user->jenis_kelamin }}</td>
                        <td class="py-3.5 px-4 whitespace-nowrap">@include('partials.badge', ['status' => $d->status])</td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="flex items-center gap-3 text-xs font-medium">
                                <a href="{{ route('admin.dokter.edit', $d) }}" class="text-blue-600 hover:underline">Edit</a>
                                <form action="{{ route('admin.dokter.destroy', $d) }}" method="POST"
                                      onsubmit="return confirm('Hapus data {{ addslashes($d->user->nama) }}? Akun login dokter ini juga akan dihapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-slate-500">Belum ada data dokter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pt-4 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500">
        <span>Menampilkan {{ $daftarDokter->count() }} dari {{ $daftarDokter->total() }} dokter</span>
        @if ($daftarDokter->hasPages())
            <div class="flex items-center gap-2">
                @if ($daftarDokter->onFirstPage())
                    <span class="px-3 py-1.5 border border-slate-200 rounded-lg text-slate-300">Sebelumnya</span>
                @else
                    <a href="{{ $daftarDokter->previousPageUrl() }}" class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50">Sebelumnya</a>
                @endif
                <span>Hal. {{ $daftarDokter->currentPage() }} / {{ $daftarDokter->lastPage() }}</span>
                @if ($daftarDokter->hasMorePages())
                    <a href="{{ $daftarDokter->nextPageUrl() }}" class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50">Berikutnya</a>
                @else
                    <span class="px-3 py-1.5 border border-slate-200 rounded-lg text-slate-300">Berikutnya</span>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
