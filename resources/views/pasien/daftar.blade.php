@extends('layouts.klinik')

@section('title', 'Daftar Berobat - AntriNik')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Daftar Berobat</h1>
        <p class="text-xs text-slate-500 mt-1">Pilih jadwal dokter dan tanggal kunjungan sesuai hari praktiknya</p>
    </div>
    <a href="{{ route('pasien.riwayat') }}" class="px-4 py-2 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 rounded-lg text-xs font-medium">
        Lihat Riwayat
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl p-6">
        <h2 class="text-base font-semibold text-slate-900 mb-4">Form Pendaftaran</h2>

        @if ($daftarJadwal->isEmpty())
            <div class="py-8 text-center text-slate-500">Belum ada jadwal dokter yang tersedia.</div>
        @else
            <form method="POST" action="{{ route('pasien.daftar.store') }}">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="poli" class="block mb-1.5 text-xs font-semibold text-slate-700">Poli</label>
                        <select id="poli" class="w-full px-3 py-2 border rounded-lg text-sm bg-white outline-none focus:border-blue-600 border-slate-200">
                            <option value="">Semua Poli</option>
                            @foreach ($daftarPoli as $p)
                                <option value="{{ $p->id_poli }}">{{ $p->nama_poli }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="tanggal_kunjungan" class="block mb-1.5 text-xs font-semibold text-slate-700">Tanggal Kunjungan</label>
                        <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan" min="{{ today()->toDateString() }}"
                               value="{{ old('tanggal_kunjungan') }}" required class="w-full px-3 py-2 border rounded-lg text-sm bg-white outline-none focus:border-blue-600 @error('tanggal_kunjungan') border-red-500 @else border-slate-200 @enderror">
                        @error('tanggal_kunjungan') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="id_jadwal" class="block mb-1.5 text-xs font-semibold text-slate-700">Jadwal Dokter</label>
                        <select id="id_jadwal" name="id_jadwal" required class="w-full px-3 py-2 border rounded-lg text-sm bg-white outline-none focus:border-blue-600 @error('id_jadwal') border-red-500 @else border-slate-200 @enderror">
                            <option value="">Pilih jadwal</option>
                            @foreach ($daftarJadwal as $j)
                                <option value="{{ $j->id_jadwal }}" data-poli="{{ $j->id_poli }}" data-hari="{{ $j->hari }}"
                                        @selected((string) old('id_jadwal') === (string) $j->id_jadwal)>
                                    {{ $j->dokter->user->nama }} · {{ $j->poli->nama_poli }} · {{ $j->label_waktu }} WIB
                                </option>
                            @endforeach
                        </select>
                        <p id="info-hari" class="mt-1.5 text-xs text-slate-500"></p>
                        @error('id_jadwal') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="keluhan" class="block mb-1.5 text-xs font-semibold text-slate-700">Keluhan</label>
                        <textarea id="keluhan" name="keluhan" maxlength="1000" placeholder="Ceritakan singkat keluhan Anda"
                                  class="w-full px-3 py-2 border rounded-lg text-sm bg-white outline-none focus:border-blue-600 @error('keluhan') border-red-500 @else border-slate-200 @enderror h-24">{{ old('keluhan') }}</textarea>
                        @error('keluhan') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-medium">Daftar Sekarang</button>
                </div>
            </form>
        @endif
    </div>

    <div class="bg-white border border-slate-200 rounded-xl p-5 h-fit">
        <h2 class="text-base font-semibold text-slate-900 mb-3">Jadwal Tersedia</h2>
        <div class="space-y-3">
            @forelse ($daftarJadwal as $j)
                <div class="border border-slate-100 rounded-lg p-3">
                    <div class="font-medium text-slate-900">{{ $j->dokter->user->nama }}</div>
                    <div class="text-xs text-slate-500">{{ $j->poli->nama_poli }} · {{ $j->dokter->spesialisasi }}</div>
                    <div class="text-xs text-slate-700 mt-1">{{ $j->label_waktu }} WIB · Kuota {{ $j->kuota_pasien }}</div>
                </div>
            @empty
                <p class="text-xs text-slate-500">Belum ada jadwal.</p>
            @endforelse
        </div>
        <p class="text-[11px] text-slate-400 mt-4">Nomor antrean diterbitkan petugas setelah pendaftaran masuk.</p>
    </div>
</div>

<script>
    (function () {
        const poli = document.getElementById('poli');
        const jadwal = document.getElementById('id_jadwal');
        const tanggal = document.getElementById('tanggal_kunjungan');
        const info = document.getElementById('info-hari');
        if (!poli || !jadwal) return;

        const HARI = ['minggu', 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];
        const kapital = s => s.charAt(0).toUpperCase() + s.slice(1);

        // Saring pilihan jadwal berdasarkan poli
        poli.addEventListener('change', () => {
            for (const opt of jadwal.options) {
                if (!opt.value) continue;
                opt.hidden = poli.value !== '' && opt.dataset.poli !== poli.value;
            }
            if (jadwal.selectedOptions[0]?.hidden) jadwal.value = '';
            cekHari();
        });

        // Beri tahu kalau tanggal yang dipilih tidak sesuai hari praktik
        function cekHari() {
            const opt = jadwal.selectedOptions[0];
            info.textContent = '';
            info.className = 'mt-1.5 text-xs text-slate-500';
            if (!opt || !opt.value) return;
            const hariJadwal = opt.dataset.hari;
            if (!tanggal.value) {
                info.textContent = 'Jadwal ini praktik setiap hari ' + kapital(hariJadwal) + '.';
                return;
            }
            const hariTanggal = HARI[new Date(tanggal.value + 'T00:00:00').getDay()];
            const cocok = hariTanggal === hariJadwal;
            info.className = 'mt-1.5 text-xs ' + (cocok ? 'text-green-700' : 'text-amber-700');
            info.textContent = cocok
                ? 'Tanggal sesuai dengan hari praktik (' + kapital(hariJadwal) + ').'
                : 'Tanggal ini hari ' + kapital(hariTanggal) + ', sedangkan jadwal hanya hari ' + kapital(hariJadwal) + '.';
        }

        jadwal.addEventListener('change', cekHari);
        tanggal.addEventListener('change', cekHari);
        cekHari();
    })();
</script>
@endsection
