<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DokterPasienController extends Controller
{
    // Daftar pasien (beserta keluhannya) yang mendaftar ke jadwal milik dokter yang sedang login
    public function index(Request $request)
    {
        try {
            $tanggal = Carbon::parse($request->query('tanggal', today()->toDateString()))->toDateString();
        } catch (\Exception $e) {
            $tanggal = today()->toDateString();
        }

        $daftarPasien = Pendaftaran::with(['user', 'jadwal.poli', 'antrean'])
            ->whereHas('jadwal', fn ($q) => $q->milikDokter(auth()->id()))
            ->whereDate('tanggal_kunjungan', $tanggal)
            ->where('status_pendaftaran', '!=', 'batal')
            ->orderBy('tanggal_pendaftaran')
            ->get()
            ->sortBy(fn ($p) => $p->antrean->nomor_antrean ?? PHP_INT_MAX)
            ->values();

        return view('dokter.pasien.index', compact('daftarPasien', 'tanggal'));
    }
}
