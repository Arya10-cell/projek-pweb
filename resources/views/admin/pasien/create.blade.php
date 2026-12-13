@extends('layouts.app')

@section('title', 'Tambah Pasien - AntriNik')

@section('content')
<div class="max-w-3xl">

    {{-- Header --}}
    <div class="mb-6">
        <a href="{{ route('admin.pasien.index') }}" class="text-xs text-slate-500 hover:text-[#1d3584]">&#8249; Kembali ke daftar pasien</a>
        <h1 class="text-2xl font-bold text-slate-900 mt-2">Tambah Pasien</h1>
        <p class="text-slate-500 mt-1">Isi data pasien. Akun login dibuat otomatis dan password sementara ditampilkan setelah data disimpan.</p>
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

    <form method="POST" action="{{ route('admin.pasien.store') }}"
          class="bg-white border border-slate-200 rounded-xl">
        @include('admin.pasien._form')

        {{-- Aksi --}}
        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 rounded-b-xl flex items-center justify-end gap-3">
            <a href="{{ route('admin.pasien.index') }}"
               class="px-4 py-2 text-xs font-semibold text-slate-600 border border-slate-200 bg-white rounded-lg hover:bg-slate-100">
                Batal
            </a>
            <button type="submit"
                    class="px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
