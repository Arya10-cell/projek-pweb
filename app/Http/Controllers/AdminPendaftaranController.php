<?php

namespace App\Http\Controllers;

use App\Models\JadwalDokter;
use App\Models\Pendaftaran;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminPendaftaranController extends Controller
{
    private const HARI = [
        1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis',
        5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu',
    ];

    public function create()
    {
        $pasien = User::where('role', 'pasien')->orderBy('nama')->get();
        $jadwal = JadwalDokter::with(['dokter', 'poli'])->bisaDidaftar()->get();

        return view('admin.pendaftaran.create', compact('pasien', 'jadwal'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pasien_id'     => 'required|exists:user,id_user',
            'jadwal_id'     => 'required|exists:jadwal_dokter,id_jadwal',
            'tgl_kunjungan' => 'required|date|after_or_equal:today',
            'keluhan'       => 'nullable|string|max:500',
        ], [
            'pasien_id.required'           => 'Pilih pasien terlebih dahulu.',
            'jadwal_id.required'           => 'Pilih jadwal dokter terlebih dahulu.',
            'tgl_kunjungan.after_or_equal' => 'Tanggal kunjungan tidak boleh sebelum hari ini.',
        ]);

        // Pastikan yang dipilih benar-benar akun pasien
        $pasien = User::where('id_user', $data['pasien_id'])->where('role', 'pasien')->first();
        if (! $pasien) {
            return back()->withInput()->withErrors(['pasien_id' => 'Akun yang dipilih bukan pasien.']);
        }

        $jadwal = JadwalDokter::with('dokter')->findOrFail($data['jadwal_id']);

        // Hanya jadwal yang sudah disetujui dokter dan dokternya aktif
        if ($jadwal->status_persetujuan !== 'disetujui' || $jadwal->dokter?->status !== 'aktif') {
            return back()->withInput()->withErrors([
                'jadwal_id' => 'Jadwal ini belum disetujui dokter atau dokternya sedang tidak aktif.',
            ]);
        }

        // Hari kunjungan harus sama dengan hari praktik dokter
        $hariKunjungan = self::HARI[Carbon::parse($data['tgl_kunjungan'])->isoWeekday()];
        if (strcasecmp($hariKunjungan, $jadwal->hari) !== 0) {
            return back()->withInput()->withErrors([
                'tgl_kunjungan' => "Dokter ini praktik hari {$jadwal->hari}, sedangkan tanggal yang dipilih jatuh pada hari {$hariKunjungan}.",
            ]);
        }

        // Cegah pendaftaran ganda (pendaftaran yang sudah batal tidak dihitung)
        $sudahAda = Pendaftaran::where('id_user', $data['pasien_id'])
            ->where('id_jadwal', $data['jadwal_id'])
            ->whereDate('tanggal_kunjungan', $data['tgl_kunjungan'])
            ->where('status_pendaftaran', '!=', Pendaftaran::BATAL)
            ->exists();
        if ($sudahAda) {
            return back()->withInput()->withErrors([
                'pasien_id' => 'Pasien ini sudah terdaftar pada jadwal dan tanggal tersebut.',
            ]);
        }

        // Cek kuota (pendaftaran yang batal tidak memakai kuota)
        if ($jadwal->jumlahTerisi($data['tgl_kunjungan']) >= $jadwal->kuota_pasien) {
            return back()->withInput()->withErrors([
                'jadwal_id' => 'Kuota jadwal ini sudah penuh pada tanggal tersebut.',
            ]);
        }

        // Diisi satu per satu supaya tidak terhalang $fillable di model
        $pendaftaran = new Pendaftaran();
        $pendaftaran->id_user             = $data['pasien_id'];
        $pendaftaran->id_jadwal           = $data['jadwal_id'];
        $pendaftaran->tanggal_pendaftaran = now()->toDateString();
        $pendaftaran->tanggal_kunjungan   = $data['tgl_kunjungan'];
        $pendaftaran->keluhan             = $data['keluhan'] ?? null;
        $pendaftaran->status_pendaftaran  = Pendaftaran::MENUNGGU;
        $pendaftaran->save();

        return redirect()
            ->route('admin.pendaftaran.create')
            ->with('success', "Pasien {$pasien->nama} berhasil didaftarkan berobat.");
    }
}