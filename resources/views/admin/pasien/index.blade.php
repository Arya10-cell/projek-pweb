@extends('layouts.app')

@section('title', 'Data pasien')

@section('content')
@php
    $btnOutline = 'border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold rounded-md transition';
@endphp

    {{-- Tabel --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">No</th>
                    <th class="px-5 py-3">Nama</th>
                    <th class="px-5 py-3">Email</th>
                    <th class="px-5 py-3">No. telepon</th>
                    <th class="px-5 py-3">Gender</th>
                    <th class="px-5 py-3">Alamat</th>
                    <th class="px-5 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($daftarPasien as $p)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3">{{ $loop->iteration }}</td>
                        <td class="px-5 py-3 font-medium text-slate-900">{{ $p->nama }}</td>
                        <td class="px-5 py-3">{{ $p->email }}</td>
                        <td class="px-5 py-3">{{ $p->no_telepon ?? '-' }}</td>
                        <td class="px-5 py-3">{{ $p->jenis_kelamin }}</td>
                        <td class="px-5 py-3">{{ \Illuminate\Support\Str::limit($p->alamat ?? '-', 40) }}</td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-1.5">
                                @if ($arsip)
                                    <form method="POST" action="{{ route('admin.pasien.restore', $p->id_user) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="{{ $btnOutline }} px-2.5 py-1 text-xs">Pulihkan</button>
                                    </form>
                                @else
                                    <a class="{{ $btnOutline }} px-2.5 py-1 text-xs"
                                       href="{{ route('admin.pasien.edit', $p) }}">Edit</a>

                                    <form method="POST" action="{{ route('admin.pasien.destroy', $p) }}"
                                          onsubmit="return confirm('Hapus pasien ini? Riwayat pendaftarannya tetap tersimpan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="border border-red-200 text-red-600 hover:bg-red-50 font-semibold rounded-md px-2.5 py-1 text-xs transition">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-slate-500 py-8">
                            {{ $arsip ? 'Arsip masih kosong.' : 'Belum ada data pasien. Tambahkan pasien pertama.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection