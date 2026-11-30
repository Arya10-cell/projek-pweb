@extends('layouts.app')
@section('title', 'Data Poli')

@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-bold text-slate-900">Kelola Data Poli</h1>
    <a href="{{ route('poli.create') }}"
       class="bg-[#1d3584] hover:bg-[#162a6b] text-white text-sm font-semibold rounded-lg px-4 py-2 transition">
        + Tambah Poli
    </a>
</div>

@if (session('success'))
    <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-2.5">
        {{ session('success') }}
    </div>
@endif

<form method="GET" class="flex gap-2 mb-4">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama poli..."
           class="w-full sm:w-80 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm outline-none focus:border-blue-600">
    <button class="border border-slate-300 hover:bg-slate-50 text-slate-700 text-sm font-semibold rounded-lg px-4 py-2 transition">
        Cari
    </button>
</form>

<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">No</th>
                    <th class="px-5 py-3">Nama Poli</th>
                    <th class="px-5 py-3">Deskripsi</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($poli as $item)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3">{{ $poli->firstItem() + $loop->index }}</td>
                        <td class="px-5 py-3 font-medium text-slate-900">{{ $item->nama_poli }}</td>
                        <td class="px-5 py-3">{{ $item->deskripsi ?? '-' }}</td>
                        <td class="px-5 py-3">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="{{ route('poli.edit', $item) }}"
                                   class="bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-md px-2.5 py-1 transition">
                                    Edit
                                </a>
                                <form action="{{ route('poli.destroy', $item) }}" method="POST"
                                      onsubmit="return confirm('Hapus poli {{ $item->nama_poli }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-md px-2.5 py-1 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-slate-500 py-8">Belum ada data poli.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $poli->links() }}</div>
@endsection