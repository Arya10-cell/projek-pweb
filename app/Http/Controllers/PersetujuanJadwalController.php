<?php

namespace App\Http\Controllers;

use App\Models\JadwalDokter;
use Illuminate\Http\Request;

class PersetujuanJadwalController extends Controller
{
    // Daftar jadwal milik dokter yang sedang login
    public function index(Request $request)
    {
        $status = $request->query('status', 'menunggu');

        if (! in_array($status, ['menunggu', 'disetujui', 'ditolak'], true)) {
            $status = 'menunggu';
        }

        $hitung = JadwalDokter::milikDokter(auth()->id())
            ->selectRaw('status_persetujuan, count(*) as total')
            ->groupBy('status_persetujuan')
            ->pluck('total', 'status_persetujuan');

        $daftarJadwal = JadwalDokter::with('poli')
            ->milikDokter(auth()->id())
            ->where('status_persetujuan', $status)
            ->orderBy('jam_mulai')
            ->get();

        return view('dokter.jadwal.index', compact('daftarJadwal', 'status', 'hitung'));
    }

    public function setujui($id)
    {
        $jadwal = $this->ambilJadwalSaya($id);

        if ($jadwal->status_persetujuan !== 'menunggu') {
            return back()->with('error', 'Jadwal ini sudah diproses sebelumnya.');
        }

        $jadwal->update([
            'status_persetujuan' => 'disetujui',
            'disetujui_pada' => now(),
            'alasan_penolakan' => null,
        ]);

        return redirect()->route('dokter.jadwal.index')
            ->with('success', 'Jadwal disetujui.');
    }

    public function tolak(Request $request, $id)
    {
        $jadwal = $this->ambilJadwalSaya($id);

        if ($jadwal->status_persetujuan !== 'menunggu') {
            return back()->with('error', 'Jadwal ini sudah diproses sebelumnya.');
        }

        $data = $request->validate([
            'alasan' => ['required', 'string', 'max:500'],
        ], [
            'alasan.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $jadwal->update([
            'status_persetujuan' => 'ditolak',
            'disetujui_pada' => null,
            'alasan_penolakan' => $data['alasan'],
        ]);

        return redirect()->route('dokter.jadwal.index')
            ->with('success', 'Jadwal ditolak. Admin akan melihat alasannya.');
    }

    // Dokter hanya boleh memproses jadwalnya sendiri (404 kalau milik dokter lain)
    private function ambilJadwalSaya($id): JadwalDokter
    {
        return JadwalDokter::milikDokter(auth()->id())->findOrFail($id);
    }
}