@extends('layouts.app')

@section('title', 'Data Pasien - AntriNik')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Data Pasien</h1>
        <p class="text-xs text-slate-500 mt-1">Kelola data pasien dan akun login pasien</p>
    </div>
    <a href="{{ route('admin.pasien.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-medium">
        + Tambah Pasien
    </a>
</div>

<div class="bg-white border border-slate-200 rounded-xl p-5">
    {{-- Tab aktif / arsip --}}
    <div class="flex gap-5 border-b border-slate-200 mb-4 text-xs font-semibold">
        <a href="{{ route('admin.pasien.index', array_filter(['q' => request('q')])) }}"
           class="pb-2.5 -mb-px border-b-2 {{ $arsip ? 'border-transparent text-slate-500 hover:text-slate-700' : 'border-blue-600 text-blue-600' }}">
            Pasien Aktif
        </a>
        <a href="{{ route('admin.pasien.index', array_filter(['arsip' => 1, 'q' => request('q')])) }}"
           class="pb-2.5 -mb-px border-b-2 {{ $arsip ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
            Arsip
        </a>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <h2 class="text-base font-semibold text-slate-900">{{ $arsip ? 'Arsip Pasien' : 'Daftar Pasien' }}</h2>

        <form action="{{ route('admin.pasien.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
            @if ($arsip) <input type="hidden" name="arsip" value="1"> @endif
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email"
                   class="w-56 px-3 py-1.5 border border-slate-200 rounded-lg text-xs bg-white outline-none focus:border-blue-600">
            <button type="submit" class="px-3.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-medium">Cari</button>
            @if (request('q'))
                <a href="{{ route('admin.pasien.index', $arsip ? ['arsip' => 1] : []) }}" class="px-3 py-1.5 border border-slate-200 rounded-lg text-xs text-slate-600 hover:bg-slate-50">Reset</a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#edf2fc] text-slate-800 text-xs font-semibold">
                    <th class="py-3 px-4 rounded-l-lg">ID Pasien</th>
                    <th class="py-3 px-4">Nama Pasien</th>
                    <th class="py-3 px-4">Kontak</th>
                    <th class="py-3 px-4">Jenis Kelamin</th>
                    <th class="py-3 px-4">Alamat</th>
                    <th class="py-3 px-4 rounded-r-lg">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($daftarPasien as $p)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-4 font-semibold text-blue-600 whitespace-nowrap">PSN-{{ str_pad($p->id_user, 3, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-3.5 px-4 font-medium text-slate-900">{{ $p->nama }}</td>
                        <td class="py-3.5 px-4">
                            <div class="text-slate-700">{{ $p->email }}</div>
                            <div class="text-xs text-slate-500">{{ $p->no_telepon ?? '-' }}</div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700">{{ $p->jenis_kelamin }}</td>
                        <td class="py-3.5 px-4 text-slate-700">{{ \Illuminate\Support\Str::limit($p->alamat ?? '-', 40) }}</td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="flex items-center gap-3 text-xs font-medium">
                                @if ($arsip)
                                    <form action="{{ route('admin.pasien.restore', $p->id_user) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-blue-600 hover:underline">Pulihkan</button>
                                    </form>
                                @else
                                    <a href="{{ route('admin.pasien.edit', $p) }}" class="text-blue-600 hover:underline">Edit</a>
                                    <form action="{{ route('admin.pasien.destroy', $p) }}" method="POST"
                                          onsubmit="return confirm('Hapus pasien {{ addslashes($p->nama) }}? Data dipindah ke arsip, riwayat pendaftarannya tetap tersimpan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-500">
                            {{ $arsip ? 'Arsip masih kosong.' : 'Belum ada data pasien.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pt-4 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500">
        <span>Menampilkan {{ $daftarPasien->count() }} dari {{ $daftarPasien->total() }} pasien</span>
        @if ($daftarPasien->hasPages())
            <div class="flex items-center gap-2">
                @if ($daftarPasien->onFirstPage())
                    <span class="px-3 py-1.5 border border-slate-200 rounded-lg text-slate-300">Sebelumnya</span>
                @else
                    <a href="{{ $daftarPasien->previousPageUrl() }}" class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50">Sebelumnya</a>
                @endif
                <span>Hal. {{ $daftarPasien->currentPage() }} / {{ $daftarPasien->lastPage() }}</span>
                @if ($daftarPasien->hasMorePages())
                    <a href="{{ $daftarPasien->nextPageUrl() }}" class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50">Berikutnya</a>
                @else
                    <span class="px-3 py-1.5 border border-slate-200 rounded-lg text-slate-300">Berikutnya</span>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
