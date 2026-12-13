@extends('layouts.app')

@section('title', 'Daftarkan Pasien Berobat - AntriNik')

@section('content')
<div class="max-w-2xl">

    {{-- Header --}}
    <div class="mb-6">
        <a href="{{ route('admin.pasien.index') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition">
            <span>&#8249;</span> Kembali ke daftar pasien
        </a>
        <h1 class="text-2xl font-bold text-slate-900 mt-4">Daftarkan Pasien Berobat</h1>
        <p class="text-slate-500 mt-1">Pilih pasien dan jadwal dokter, lalu tentukan tanggal kunjungan.</p>
    </div>

    @if (session('success'))
        <div class="mb-5 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-800 text-xs font-medium">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="mb-5 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs">
            <p class="font-semibold mb-1">Pendaftaran belum bisa disimpan:</p>
            <ul class="list-disc pl-4 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.pendaftaran.store') }}" class="bg-white border border-slate-200 rounded-xl">
        @csrf

        <div class="p-6 space-y-5">

            {{-- Pasien --}}
            <div>
                <label for="pasien_id" class="block text-xs font-semibold text-slate-700 mb-1.5">Pasien</label>
                <select id="pasien_id" name="pasien_id" required
                        class="w-full border rounded-lg px-3 py-2.5 text-sm bg-white outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100
                               {{ $errors->has('pasien_id') ? 'border-red-400' : 'border-slate-200' }}">
                    <option value="">Pilih pasien</option>
                    @foreach ($pasien as $p)
                        <option value="{{ $p->id_user }}"
                                {{ (string) old('pasien_id', request('pasien_id')) === (string) $p->id_user ? 'selected' : '' }}>
                            {{ $p->nama }}{{ $p->no_telepon ? ' - ' . $p->no_telepon : '' }}
                        </option>
                    @endforeach
                </select>
                @error('pasien_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Jadwal --}}
            <div>
                <label for="jadwal_id" class="block text-xs font-semibold text-slate-700 mb-1.5">Jadwal dokter</label>
                <select id="jadwal_id" name="jadwal_id" required
                        class="w-full border rounded-lg px-3 py-2.5 text-sm bg-white outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100
                               {{ $errors->has('jadwal_id') ? 'border-red-400' : 'border-slate-200' }}">
                    <option value="">Pilih jadwal</option>
                    @foreach ($jadwal as $j)
                        @php
                            $namaDokter = data_get($j, 'dokter.nama') ?? data_get($j, 'dokter.user.nama') ?? 'Dokter #' . $j->getKey();
                            $namaPoli   = data_get($j, 'poli.nama_poli') ?? data_get($j, 'poli.nama') ?? '-';
                        @endphp
                        <option value="{{ $j->getKey() }}" data-hari="{{ $j->hari }}"
                                {{ (string) old('jadwal_id') === (string) $j->getKey() ? 'selected' : '' }}>
                            {{ $namaDokter }} - {{ $namaPoli }},
                            {{ $j->hari }} {{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }}-{{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}
                        </option>
                    @endforeach
                </select>
                @error('jadwal_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Tanggal --}}
            <div>
                <label for="tgl_kunjungan" class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal kunjungan</label>
                <input type="date" id="tgl_kunjungan" name="tgl_kunjungan" required
                       value="{{ old('tgl_kunjungan') }}" min="{{ now()->toDateString() }}"
                       class="w-full border rounded-lg px-3 py-2.5 text-sm outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100
                              {{ $errors->has('tgl_kunjungan') ? 'border-red-400' : 'border-slate-200' }}">
                <p id="info-hari" class="text-xs text-slate-500 mt-1">Tanggal harus jatuh pada hari praktik dokter.</p>
                @error('tgl_kunjungan') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Keluhan --}}
            <div>
                <label for="keluhan" class="block text-xs font-semibold text-slate-700 mb-1.5">Keluhan</label>
                <textarea id="keluhan" name="keluhan" rows="4" placeholder="Keluhan yang disampaikan pasien"
                          class="w-full border border-slate-200 rounded-lg px-3 py-2.5 text-sm outline-none resize-y transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100">{{ old('keluhan') }}</textarea>
                @error('keluhan') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 rounded-b-xl flex items-center justify-end gap-3">
            <a href="{{ route('admin.pasien.index') }}"
               class="px-4 py-2 text-xs font-semibold text-slate-600 border border-slate-200 bg-white rounded-lg hover:bg-slate-100">
                Batal
            </a>
            <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg">
                Daftarkan berobat
            </button>
        </div>
    </form>
</div>

<script>
    (function () {
        const jadwal = document.getElementById('jadwal_id');
        const tanggal = document.getElementById('tgl_kunjungan');
        const info = document.getElementById('info-hari');
        const namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        function set(teks, kelas) {
            info.textContent = teks;
            info.className = 'text-xs mt-1 ' + kelas;
        }

        function cekHari() {
            const opt = jadwal.options[jadwal.selectedIndex];
            const hariDokter = opt ? opt.dataset.hari : '';

            if (!hariDokter) return set('Tanggal harus jatuh pada hari praktik dokter.', 'text-slate-500');
            if (!tanggal.value) return set('Dokter ini praktik hari ' + hariDokter + '.', 'text-slate-500');

            const hariTerpilih = namaHari[new Date(tanggal.value + 'T00:00:00').getDay()];
            if (hariTerpilih.toLowerCase() === hariDokter.toLowerCase()) {
                set('Sesuai: ' + hariTerpilih + '.', 'text-green-700');
            } else {
                set('Dokter praktik hari ' + hariDokter + ', tanggal ini jatuh pada hari ' + hariTerpilih + '.', 'text-red-600');
            }
        }

        jadwal.addEventListener('change', cekHari);
        tanggal.addEventListener('change', cekHari);
        cekHari();
    })();
</script>
@endsection