<?php

namespace App\Http\Controllers;

use App\Models\Antrean;
use App\Models\JadwalDokter;
use App\Models\Pendaftaran;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Fitur pasien: Daftar Berobat, Batalkan Daftar, Riwayat Kunjungan.
 * Nomor antrean TIDAK dibuat di sini — diterbitkan lewat modul antrean.
 */
class PendaftaranController extends Controller
{
    // DAFTAR BEROBAT: form
    public function create()
    {
        $daftarPoli = Poli::orderBy('nama_poli')->get();

        $daftarJadwal = JadwalDokter::query()
            ->with(['dokter.user', 'poli'])
            ->bisaDidaftar()
            ->get()
            ->sortBy(fn ($j) => [array_search($j->hari, ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu']), $j->jam_mulai])
            ->values();

        return view('pasien.daftar', compact('daftarPoli', 'daftarJadwal'));
    }

    // DAFTAR BEROBAT: simpan
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_jadwal' => ['required', 'integer', 'exists:jadwal_dokter,id_jadwal'],
            'tanggal_kunjungan' => ['required', 'date', 'after_or_equal:today'],
            'keluhan' => ['nullable', 'string', 'max:1000'],
        ], [
            'id_jadwal.required' => 'Pilih jadwal dokter.',
            'id_jadwal.exists' => 'Jadwal dokter tidak ditemukan.',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'tanggal_kunjungan.date' => 'Tanggal kunjungan tidak valid.',
            'tanggal_kunjungan.after_or_equal' => 'Tanggal kunjungan tidak boleh sebelum hari ini.',
            'keluhan.max' => 'Keluhan maksimal 1000 karakter.',
        ]);

        $tanggal = Carbon::parse($data['tanggal_kunjungan'])->startOfDay();
        $idUser = $request->user()->id_user;

        $hasil = DB::transaction(function () use ($data, $tanggal, $idUser) {
            // Kunci baris jadwal supaya dua pasien tidak merebut slot kuota terakhir bersamaan
            $jadwal = JadwalDokter::with('dokter')->lockForUpdate()->findOrFail($data['id_jadwal']);

            if ($jadwal->dokter?->status !== 'aktif') {
                return ['id_jadwal', 'Dokter pada jadwal ini sedang tidak aktif.'];
            }

            if ($jadwal->status_persetujuan !== 'disetujui') {
                return ['id_jadwal', 'Jadwal ini belum disetujui dokter.'];
            }

            if (! $jadwal->berlakuPada($tanggal)) {
                return ['tanggal_kunjungan', 'Jadwal ini hanya hari ' . ucfirst($jadwal->hari) . ', sedangkan '
                    . $tanggal->translatedFormat('d-m-Y') . ' adalah hari ' . ucfirst(JadwalDokter::hariDari($tanggal)) . '.'];
            }

            if ($tanggal->isToday() && now()->format('H:i:s') >= $jadwal->jam_selesai) {
                return ['tanggal_kunjungan', 'Jam praktik jadwal ini untuk hari ini sudah selesai.'];
            }

            $sudahDaftar = Pendaftaran::where('id_user', $idUser)
                ->where('id_jadwal', $jadwal->id_jadwal)
                ->whereDate('tanggal_kunjungan', $tanggal)
                ->where('status_pendaftaran', '!=', Pendaftaran::BATAL)
                ->exists();

            if ($sudahDaftar) {
                return ['id_jadwal', 'Anda sudah terdaftar di jadwal ini pada tanggal tersebut.'];
            }

            if ($jadwal->jumlahTerisi($tanggal->toDateString()) >= $jadwal->kuota_pasien) {
                return ['id_jadwal', 'Kuota pasien untuk jadwal ini pada tanggal tersebut sudah penuh.'];
            }

            Pendaftaran::create([
                'id_user' => $idUser,
                'id_jadwal' => $jadwal->id_jadwal,
                'tanggal_pendaftaran' => today(),
                'tanggal_kunjungan' => $tanggal->toDateString(),
                'keluhan' => $data['keluhan'] ?? null,
                'status_pendaftaran' => Pendaftaran::MENUNGGU,
            ]);

            return null;
        });

        if ($hasil) {
            [$field, $pesan] = $hasil;

            return back()->withErrors([$field => $pesan])->withInput();
        }

        return redirect()->route('pasien.riwayat')
            ->with('success', 'Pendaftaran berhasil. Silakan tunggu nomor antrean diterbitkan petugas.');
    }

    // BATALKAN DAFTAR
    public function batal(Request $request, Pendaftaran $pendaftaran)
    {
        // Pasien hanya boleh membatalkan pendaftarannya sendiri
        abort_unless($pendaftaran->id_user === $request->user()->id_user, 404);

        if (! $pendaftaran->bisaDibatalkan()) {
            return back()->with('error', 'Pendaftaran ini sudah tidak bisa dibatalkan.');
        }

        DB::transaction(function () use ($pendaftaran) {
            $pendaftaran->update(['status_pendaftaran' => Pendaftaran::BATAL]);

            // Kalau nomor antrean sudah terbit, tandai dilewati supaya tidak dipanggil
            $pendaftaran->antrean?->update(['status_antrean' => Antrean::DILEWATI]);
        });

        return back()->with('success', 'Pendaftaran berhasil dibatalkan.');
    }

    // RIWAYAT KUNJUNGAN
    public function riwayat(Request $request)
    {
        $status = in_array($request->status, Pendaftaran::STATUS, true) ? $request->status : null;

        $riwayat = Pendaftaran::query()
            ->with(['jadwal.dokter.user', 'jadwal.poli', 'antrean'])
            ->where('id_user', $request->user()->id_user)
            ->when($status, fn ($q) => $q->where('status_pendaftaran', $status))
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id_pendaftaran')
            ->paginate(10)
            ->withQueryString();

        return view('pasien.riwayat', compact('riwayat', 'status'));
    }
}
