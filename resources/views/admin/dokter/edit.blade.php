@extends('layouts.app')

@section('title', 'Edit Dokter - AntriNik')

@section('content')
{{-- Breadcrumb + tombol kembali --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <nav class="flex items-center gap-2 text-xs">
        <a href="{{ route('dashboard.index') }}"
           class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-blue-600 transition">
            Dashboard
        </a>
        <span class="text-slate-400">/</span>
        <a href="{{ route('admin.dokter.index') }}"
           class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-blue-600 transition">
            Data Dokter
        </a>
        <span class="text-slate-400">/</span>
        <span class="px-3 py-1.5 bg-blue-50 border border-blue-200 rounded-lg text-blue-700 font-semibold">
            Edit Dokter
        </span>
    </nav>

    <a href="{{ route('admin.dokter.index') }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold transition">
        <span>&#8249;</span> Kembali
    </a>
</div>

{{-- Judul --}}
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Edit Dokter</h1>
    <p class="text-xs text-slate-500 mt-1 max-w-xl">
        Ubah data dokter di bawah. Dokter berstatus nonaktif tidak muncul di pilihan jadwal saat pasien mendaftar.
    </p>
</div>

<div class="bg-white border border-slate-200 rounded-xl p-6 max-w-3xl">
    <form method="POST" action="{{ route('admin.dokter.update', $dokter) }}">
        @method('PUT')
        @include('admin.dokter._form')

        <div class="flex items-center gap-2 mt-6">
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-medium">Simpan Perubahan</button>
            <a href="{{ route('admin.dokter.index') }}" class="px-4 py-2 border border-slate-200 rounded-lg text-xs text-slate-600 hover:bg-slate-50">Batal</a>
        </div>
    </form>
</div>
@endsection