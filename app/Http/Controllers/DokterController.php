<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Kelola Data Dokter (admin).
 * Satu dokter = satu akun di tabel `user` (role dokter) + satu baris di tabel `dokter`.
 */
class DokterController extends Controller
{
    // READ: daftar dokter + pencarian + filter status
    public function index(Request $request)
    {
        $daftarDokter = Dokter::query()
            ->join('user', 'user.id_user', '=', 'dokter.id_user')
            ->whereNull('user.deleted_at')
            ->select('dokter.*')
            ->with('user')
            ->when($request->q, function ($qb, $q) {
                $qb->where(function ($w) use ($q) {
                    $w->where('user.nama', 'like', "%{$q}%")
                      ->orWhere('user.email', 'like', "%{$q}%")
                      ->orWhere('dokter.spesialisasi', 'like', "%{$q}%");
                });
            })
            ->when(in_array($request->status, ['aktif', 'nonaktif'], true), fn ($qb) => $qb->where('dokter.status', $request->status))
            ->orderBy('user.nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.dokter.index', compact('daftarDokter'));
    }

    // CREATE: form
    public function create()
    {
        return view('admin.dokter.create');
    }

    // CREATE: simpan akun user + data dokter sekaligus
    public function store(Request $request)
    {
        $data = $this->validasi($request);

        $passwordSementara = Str::random(8);

        DB::transaction(function () use ($data, $passwordSementara) {
            $user = User::create([
                'nama' => $data['nama'],
                'email' => $data['email'],
                'password' => Hash::make($passwordSementara),
                'no_telepon' => $data['no_telepon'] ?? null,
                'alamat' => $data['alamat'] ?? null,
                'jenis_kelamin' => $data['jenis_kelamin'],
                'role' => 'dokter', // dikunci, tidak dari form
            ]);

            Dokter::create([
                'id_user' => $user->id_user,
                'spesialisasi' => $data['spesialisasi'],
                'status' => $data['status'],
            ]);
        });

        return redirect()->route('admin.dokter.index')
            ->with('success', "Dokter berhasil ditambahkan. Password sementara untuk login: {$passwordSementara}");
    }

    // UPDATE: form
    public function edit(Dokter $dokter)
    {
        $dokter->load('user');

        return view('admin.dokter.edit', compact('dokter'));
    }

    // UPDATE: simpan
    public function update(Request $request, Dokter $dokter)
    {
        $data = $this->validasi($request, $dokter);

        DB::transaction(function () use ($data, $dokter) {
            $dokter->user->update([
                'nama' => $data['nama'],
                'email' => $data['email'],
                'no_telepon' => $data['no_telepon'] ?? null,
                'alamat' => $data['alamat'] ?? null,
                'jenis_kelamin' => $data['jenis_kelamin'],
            ]);

            $dokter->update([
                'spesialisasi' => $data['spesialisasi'],
                'status' => $data['status'],
            ]);
        });

        return redirect()->route('admin.dokter.index')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }

    // DELETE: hanya kalau dokter belum punya jadwal
    public function destroy(Dokter $dokter)
    {
        // jadwal_dokter & pendaftaran memakai cascadeOnDelete, jadi menghapus dokter
        // yang masih punya jadwal akan ikut menghapus riwayat pendaftaran pasien.
        if (JadwalDokter::where('id_dokter', $dokter->id_dokter)->exists()) {
            return back()->with('error', 'Dokter ini masih punya jadwal praktik. Ubah statusnya menjadi nonaktif, atau hapus jadwalnya dulu.');
        }

        DB::transaction(function () use ($dokter) {
            $user = $dokter->user;
            $dokter->delete();
            $user?->forceDelete();
        });

        return redirect()->route('admin.dokter.index')
            ->with('success', 'Data dokter berhasil dihapus.');
    }

    private function validasi(Request $request, ?Dokter $dokter = null): array
    {
        $emailUnik = Rule::unique('user', 'email');

        if ($dokter) {
            $emailUnik->ignore($dokter->id_user, 'id_user');
        }

        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', $emailUnik],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'spesialisasi' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ], [
            'required' => ':attribute wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'in' => ':attribute tidak valid.',
            'max' => ':attribute terlalu panjang.',
        ], [
            'nama' => 'Nama',
            'email' => 'Email',
            'no_telepon' => 'No. telepon',
            'jenis_kelamin' => 'Jenis kelamin',
            'spesialisasi' => 'Spesialisasi',
            'status' => 'Status',
        ]);
    }
}
