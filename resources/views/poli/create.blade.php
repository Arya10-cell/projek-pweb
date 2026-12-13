@extends('layouts.app')

@section('title', 'Tambah Poli - AntriNik')

@section('content')
<div class="max-w-2xl">

    {{-- Header --}}
    <div class="mb-6">
        <a href="{{ route('poli.index') }}" class="text-xs text-slate-500 hover:text-[#1d3584]">&#8249; Kembali ke daftar poli</a>
        <h1 class="text-2xl font-bold text-slate-900 mt-2">Tambah Poli</h1>
        <p class="text-slate-500 mt-1">Isi nama dan deskripsi poli yang baru.</p>
    </div>

    {{-- Error validasi --}}
    @if ($errors->any())
        <div class="mb-5 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs">
            <p class="font-semibold mb-1">Data belum bisa disimpan:</p>
            <ul class="list-disc pl-4 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('poli.store') }}" class="bg-white border border-slate-200 rounded-xl">
        @csrf

        <div class="p-6 space-y-5">

            {{-- Nama poli --}}
            <div>
                <label for="nama_poli" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama poli</label>
                <input type="text" id="nama_poli" name="nama_poli" value="{{ old('nama_poli') }}" required
                       placeholder="Contoh: Poli Gigi"
                       class="w-full border rounded-lg px-3 py-2.5 text-sm outline-none transition
                              focus:border-blue-600 focus:ring-2 focus:ring-blue-100
                              {{ $errors->has('nama_poli') ? 'border-red-400' : 'border-slate-200' }}">
                @error('nama_poli') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Deskripsi --}}
            <div>
                <label for="deskripsi" class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4"
                          placeholder="Layanan yang tersedia di poli ini"
                          class="w-full border rounded-lg px-3 py-2.5 text-sm outline-none transition resize-y
                                 focus:border-blue-600 focus:ring-2 focus:ring-blue-100
                                 {{ $errors->has('deskripsi') ? 'border-red-400' : 'border-slate-200' }}">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Aksi --}}
        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 rounded-b-xl flex items-center justify-end gap-3">
            <a href="{{ route('poli.index') }}"
               class="px-4 py-2 text-xs font-semibold text-slate-600 border border-slate-200 bg-white rounded-lg hover:bg-slate-100">
                Batal
            </a>
            <button type="submit"
                    class="px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg">
                Simpan poli
            </button>
        </div>
    </form>
</div>
@endsection