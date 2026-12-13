@csrf

@php
    $pasien = $pasien ?? null;
    $inputClass = 'w-full border rounded-lg px-3 py-2.5 text-sm outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100';
@endphp

<div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">

    {{-- Nama --}}
    <div class="sm:col-span-2">
        <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama lengkap</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $pasien?->nama) }}" required
               class="{{ $inputClass }} {{ $errors->has('nama') ? 'border-red-400' : 'border-slate-200' }}">
        @error('nama') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- Email --}}
    <div>
        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $pasien?->email) }}" required
               class="{{ $inputClass }} {{ $errors->has('email') ? 'border-red-400' : 'border-slate-200' }}">
        @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- No. telepon --}}
    <div>
        <label for="no_telepon" class="block text-xs font-semibold text-slate-700 mb-1.5">No. telepon</label>
        <input type="text" id="no_telepon" name="no_telepon" inputmode="numeric" pattern="[0-9]{9,15}" maxlength="15"
            title="Hanya angka, 9 sampai 15 digit"
               oninput="this.value = this.value.replace(/[^0-9]/g, '')"
               value="{{ old('no_telepon', $pasien?->no_telepon) }}"
               class="{{ $inputClass }} {{ $errors->has('no_telepon') ? 'border-red-400' : 'border-slate-200' }}">
        @error('no_telepon') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- Jenis kelamin --}}
    <div class="sm:col-span-2">
        <span class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis kelamin</span>
        @php $jk = old('jenis_kelamin', $pasien?->jenis_kelamin); @endphp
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
        <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat <span class="text-red-500">*</span></label>
        <textarea id="alamat" name="alamat" rows="4" required
                  class="{{ $inputClass }} resize-y {{ $errors->has('alamat') ? 'border-red-400' : 'border-slate-200' }}">{{ old('alamat', $pasien?->alamat) }}</textarea>
        @error('alamat') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>
</div>
