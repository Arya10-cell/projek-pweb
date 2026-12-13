@extends('layouts.app')

@section('title', 'Daftar Berobat - AntriNik')

@section('content')
@php
    $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    $poliList = collect($jadwal)->map(fn ($j) => $j->poli->nama_poli ?? null)->filter()->unique()->sort()->values();
@endphp

<div>
    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Daftar Berobat</h1>
        <p class="text-slate-500 mt-1">Pilih jadwal dokter, lalu isi tanggal kunjungan dan keluhanmu.</p>
    </div>

    @if (session('success'))
        <div class="mb-5 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-800 text-xs font-medium">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="mb-5 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs font-medium">{{ session('error') }}</div>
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

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">

        {{-- ===== Daftar jadwal + filter ===== --}}
        <div class="xl:col-span-2 bg-white border border-slate-200 rounded-xl">
            <div class="px-6 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-semibold text-slate-900">Jadwal dokter tersedia</h2>

                <div class="flex items-center gap-2">
                    <select id="filter-poli"
                            class="border border-slate-200 rounded-lg px-3 py-2 text-xs bg-white outline-none focus:border-blue-600 cursor-pointer">
                        <option value="">Semua Poli</option>
                        @foreach ($poliList as $namaPoli)
                            <option value="{{ strtolower($namaPoli) }}">{{ $namaPoli }}</option>
                        @endforeach
                    </select>

                    <select id="filter-hari"
                            class="border border-slate-200 rounded-lg px-3 py-2 text-xs bg-white outline-none focus:border-blue-600 cursor-pointer">
                        <option value="">Semua Hari</option>
                        @foreach ($hariList as $h)
                            <option value="{{ strtolower($h) }}">{{ $h }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50 text-xs font-semibold text-slate-600">
                            <th class="px-6 py-3">Dokter</th>
                            <th class="px-6 py-3">Poli</th>
                            <th class="px-6 py-3">Hari</th>
                            <th class="px-6 py-3">Jam praktik</th>
                            <th class="px-6 py-3">Kuota</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($jadwal as $j)
                            <tr class="jadwal-row hover:bg-slate-50"
                                data-poli="{{ strtolower($j->poli->nama_poli ?? '') }}"
                                data-hari="{{ strtolower($j->hari) }}">
                                <td class="px-6 py-3.5 font-medium text-slate-900">{{ $j->dokter->nama ?? '-' }}</td>
                                <td class="px-6 py-3.5">{{ $j->poli->nama_poli ?? '-' }}</td>
                                <td class="px-6 py-3.5">{{ $j->hari }}</td>
                                <td class="px-6 py-3.5 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }} -
                                    {{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }} WIB
                                </td>
                                <td class="px-6 py-3.5">{{ $j->kuota }} pasien</td>
                                <td class="px-6 py-3.5 text-right">
                                    <button type="button"
                                            class="btn-pilih px-3 py-1.5 text-xs font-semibold text-blue-700 border border-blue-200 rounded-lg hover:bg-blue-50"
                                            data-id="{{ $j->getKey() }}"
                                            data-label="{{ ($j->dokter->nama ?? '-') . ' - ' . ($j->poli->nama_poli ?? '-') . ', ' . $j->hari }}">
                                        Pilih
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-500">Belum ada jadwal dokter yang tersedia.</td>
                            </tr>
                        @endforelse

                        <tr id="baris-kosong" class="hidden">
                            <td colspan="6" class="px-6 py-10 text-center text-slate-500">
                                Tidak ada jadwal untuk poli dan hari yang dipilih.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ===== Form pendaftaran ===== --}}
        <form method="POST" action="{{ route('pasien.daftar.store') }}"
              class="bg-white border border-slate-200 rounded-xl xl:sticky xl:top-20">
            @csrf
            <input type="hidden" name="jadwal_id" id="jadwal_id" value="{{ old('jadwal_id') }}">

            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="font-semibold text-slate-900">Form pendaftaran</h2>
            </div>

            <div class="p-6 space-y-5">
                <div>
                    <span class="block text-xs font-semibold text-slate-700 mb-1.5">Jadwal dipilih</span>
                    <div id="jadwal-terpilih"
                         class="border border-dashed border-slate-300 rounded-lg px-3 py-2.5 text-sm text-slate-500 bg-slate-50">
                        Belum ada jadwal. Klik "Pilih" pada tabel.
                    </div>
                </div>

                <div>
                    <label for="tgl_kunjungan" class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal kunjungan</label>
                    <input type="date" id="tgl_kunjungan" name="tgl_kunjungan"
                           value="{{ old('tgl_kunjungan') }}" min="{{ now()->toDateString() }}" required
                           class="w-full border border-slate-200 rounded-lg px-3 py-2.5 text-sm outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label for="keluhan" class="block text-xs font-semibold text-slate-700 mb-1.5">Keluhan</label>
                    <textarea id="keluhan" name="keluhan" rows="4" required
                              placeholder="Ceritakan keluhan yang kamu rasakan"
                              class="w-full border border-slate-200 rounded-lg px-3 py-2.5 text-sm outline-none resize-y focus:border-blue-600 focus:ring-2 focus:ring-blue-100">{{ old('keluhan') }}</textarea>
                </div>
            </div>

            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 rounded-b-xl flex items-center justify-end gap-3">
                <a href="{{ route('pasien.riwayat') }}"
                   class="px-4 py-2 text-xs font-semibold text-slate-600 border border-slate-200 bg-white rounded-lg hover:bg-slate-100">
                    Lihat riwayat
                </a>
                <button type="submit"
                        class="px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg">
                    Daftar berobat
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        const fPoli = document.getElementById('filter-poli');
        const fHari = document.getElementById('filter-hari');
        const barisKosong = document.getElementById('baris-kosong');
        const rows = document.querySelectorAll('.jadwal-row');

        function terapkanFilter() {
            const poli = fPoli.value;
            const hari = fHari.value;
            let tampil = 0;

            rows.forEach(function (row) {
                const cocok = (!poli || row.dataset.poli === poli) && (!hari || row.dataset.hari === hari);
                row.classList.toggle('hidden', !cocok);
                if (cocok) tampil++;
            });

            barisKosong.classList.toggle('hidden', tampil > 0 || rows.length === 0);
        }

        fPoli.addEventListener('change', terapkanFilter);
        fHari.addEventListener('change', terapkanFilter);

        // Pilih jadwal
        const inputJadwal = document.getElementById('jadwal_id');
        const kotakTerpilih = document.getElementById('jadwal-terpilih');

        function tampilkanPilihan(label) {
            kotakTerpilih.textContent = label;
            kotakTerpilih.classList.remove('text-slate-500', 'bg-slate-50', 'border-dashed', 'border-slate-300');
            kotakTerpilih.classList.add('text-slate-900', 'bg-blue-50', 'border-blue-200', 'font-medium');
        }

        document.querySelectorAll('.btn-pilih').forEach(function (btn) {
            btn.addEventListener('click', function () {
                inputJadwal.value = btn.dataset.id;
                tampilkanPilihan(btn.dataset.label);
                document.getElementById('tgl_kunjungan').focus();
            });
        });

        // Pulihkan pilihan setelah validasi gagal
        if (inputJadwal.value) {
            const btn = document.querySelector('.btn-pilih[data-id="' + inputJadwal.value + '"]');
            if (btn) tampilkanPilihan(btn.dataset.label);
        }
    })();
</script>
@endsection