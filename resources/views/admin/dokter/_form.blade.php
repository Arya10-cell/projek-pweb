@csrf

@php($u = $dokter->user ?? null)

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label class="block mb-1.5 text-xs font-semibold text-slate-700" for="nama">Nama lengkap</label>
        <input class="w-full px-3 py-2 border rounded-lg text-sm bg-white outline-none focus:border-blue-600 @error('nama') border-red-500 @else border-slate-200 @enderror" type="text" id="nama" name="nama" value="{{ old('nama', $u->nama ?? '') }}" placeholder="dr. Budi Santoso" required>
        @error('nama') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1.5 text-xs font-semibold text-slate-700" for="spesialisasi">Spesialisasi</label>
        <input class="w-full px-3 py-2 border rounded-lg text-sm bg-white outline-none focus:border-blue-600 @error('spesialisasi') border-red-500 @else border-slate-200 @enderror" type="text" id="spesialisasi" name="spesialisasi" value="{{ old('spesialisasi', $dokter->spesialisasi ?? '') }}" placeholder="Dokter Umum" required>
        @error('spesialisasi') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1.5 text-xs font-semibold text-slate-700" for="email">Email (untuk login)</label>
        <input class="w-full px-3 py-2 border rounded-lg text-sm bg-white outline-none focus:border-blue-600 @error('email') border-red-500 @else border-slate-200 @enderror" type="email" id="email" name="email" value="{{ old('email', $u->email ?? '') }}" required>
        @error('email') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1.5 text-xs font-semibold text-slate-700" for="no_telepon">No. telepon</label>
        <input class="w-full px-3 py-2 border rounded-lg text-sm bg-white outline-none focus:border-blue-600 @error('no_telepon') border-red-500 @else border-slate-200 @enderror" type="text" id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $u->no_telepon ?? '') }}">
        @error('no_telepon') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1.5 text-xs font-semibold text-slate-700" for="jenis_kelamin">Jenis kelamin</label>
        <select class="w-full px-3 py-2 border rounded-lg text-sm bg-white outline-none focus:border-blue-600 @error('jenis_kelamin') border-red-500 @else border-slate-200 @enderror" id="jenis_kelamin" name="jenis_kelamin" required>
            <option value="">Pilih</option>
            @foreach (['Laki-laki', 'Perempuan'] as $jk)
                <option value="{{ $jk }}" @selected(old('jenis_kelamin', $u->jenis_kelamin ?? '') === $jk)>{{ $jk }}</option>
            @endforeach
        </select>
        @error('jenis_kelamin') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1.5 text-xs font-semibold text-slate-700" for="status">Status</label>
        <select class="w-full px-3 py-2 border rounded-lg text-sm bg-white outline-none focus:border-blue-600 @error('status') border-red-500 @else border-slate-200 @enderror" id="status" name="status" required>
            @foreach (['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $val => $teks)
                <option value="{{ $val }}" @selected(old('status', $dokter->status ?? 'aktif') === $val)>{{ $teks }}</option>
            @endforeach
        </select>
        @error('status') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block mb-1.5 text-xs font-semibold text-slate-700" for="alamat">Alamat</label>
        <textarea class="w-full px-3 py-2 border rounded-lg text-sm bg-white outline-none focus:border-blue-600 h-24 @error('alamat') border-red-500 @else border-slate-200 @enderror" id="alamat" name="alamat">{{ old('alamat', $u->alamat ?? '') }}</textarea>
        @error('alamat') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
</div>
