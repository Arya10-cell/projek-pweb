@extends('layouts.app')

@section('title', 'Edit Pasien - AntriNik')

@section('content')
<div class="max-w-3xl">

    {{-- Header --}}
    <div class="mb-6">
        <a href="{{ route('admin.pasien.index') }}" class="text-xs text-slate-500 hover:text-[#1d3584]">&#8249; Kembali ke daftar pasien</a>
        <h1 class="text-2xl font-bold text-slate-900 mt-2">Edit Pasien</h1>
        <p class="text-slate-500 mt-1">Ubah data pasien, lalu simpan perubahan.</p>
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

    <form method="POST" action="{{ route('admin.pasien.update', $pasien->id_user) }}"
          class="bg-white border border-slate-200 rounded-xl">
        @csrf
        @method('PUT')

        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">

            {{-- Nama --}}
            <div class="sm:col-span-2">
                <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama lengkap</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $pasien->nama) }}" required
                       class="w-full border rounded-lg px-3 py-2.5 text-sm outline-none transition
                              focus:border-blue-600 focus:ring-2 focus:ring-blue-100
                              {{ $errors->has('nama') ? 'border-red-400' : 'border-slate-200' }}">
                @error('nama') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $pasien->email) }}" required
                       class="w-full border rounded-lg px-3 py-2.5 text-sm outline-none transition
                              focus:border-blue-600 focus:ring-2 focus:ring-blue-100
                              {{ $errors->has('email') ? 'border-red-400' : 'border-slate-200' }}">
                @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- No. telepon --}}
            <div>
                <label for="no_telepon" class="block text-xs font-semibold text-slate-700 mb-1.5">No. telepon</label>
                <input type="text" id="no_telepon" name="no_telepon" inputmode="tel"
                       value="{{ old('no_telepon', $pasien->no_telepon) }}"
                       class="w-full border rounded-lg px-3 py-2.5 text-sm outline-none transition
                              focus:border-blue-600 focus:ring-2 focus:ring-blue-100
                              {{ $errors->has('no_telepon') ? 'border-red-400' : 'border-slate-200' }}">
                @error('no_telepon') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Jenis kelamin --}}
            <div class="sm:col-span-2">
                <span class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis kelamin</span>
                @php $jk = old('jenis_kelamin', $pasien->jenis_kelamin); @endphp
                <div class="grid grid-cols-2 gap-3 max-w-sm">
                    @foreach (['Laki-laki', 'Perempuan'] as $opsi)
                        <label class="flex items-center gap-2.5 border rounded-lg px-3 py-2.5 cursor-pointer transition
                                      has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50
                                      border-slate-200 hover:bg-slate-50">
                            <input type="radio" name="jenis_kelamin" value="{{ $opsi }}"
                                   {{ $jk === $opsi ? 'checked' : '' }} class="accent-[#1d3584]">
                            <span class="text-sm">{{ $opsi }}</span>
                        </label>
                    @endforeach
                </div>
                @error('jenis_kelamin') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Alamat --}}
            <div class="sm:col-span-2">
                <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat</label>
                <textarea id="alamat" name="alamat" rows="4"
                          class="w-full border rounded-lg px-3 py-2.5 text-sm outline-none transition resize-y
                                 focus:border-blue-600 focus:ring-2 focus:ring-blue-100
                                 {{ $errors->has('alamat') ? 'border-red-400' : 'border-slate-200' }}">{{ old('alamat', $pasien->alamat) }}</textarea>
                @error('alamat') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Aksi --}}
        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 rounded-b-xl flex items-center justify-end gap-3">
            <a href="{{ route('admin.pasien.index') }}"
               class="px-4 py-2 text-xs font-semibold text-slate-600 border border-slate-200 bg-white rounded-lg hover:bg-slate-100">
                Batal
            </a>
            <button type="submit"
                    class="px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg">
                Simpan perubahan
            </button>
        </div>
    </form>
</div>
@endsection