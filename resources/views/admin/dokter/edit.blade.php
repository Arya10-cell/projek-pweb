@extends('layouts.klinik')

@section('title', 'Edit Dokter - AntriNik')

@section('content')
<div class="mb-5">
    <a href="{{ route('admin.dokter.index') }}" class="text-xs font-medium text-blue-600 hover:underline">&#8249; Kembali ke Data Dokter</a>
    <h1 class="text-2xl font-bold text-slate-900 mt-2">Edit Dokter</h1>
    <p class="text-xs text-slate-500 mt-1">Dokter berstatus nonaktif tidak muncul di pilihan jadwal saat pasien mendaftar.</p>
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
