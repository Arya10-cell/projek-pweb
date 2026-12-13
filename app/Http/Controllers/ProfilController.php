<?php

namespace App\Http\Controllers;

use App\Models\JadwalDokter;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Profil akun untuk semua role (admin, dokter, pasien):
 * lihat identitas, ubah data diri, dan ganti password.
 */
class ProfilController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        $user->loadMissing('dokter');

        // Ringkasan kecil sesuai role
        $ringkasan = match ($user->role) {
            'pasien' => [
                'Total kunjungan' => Pendaftaran::where('id_user', $user->id_user)->count(),
                'Kunjungan menunggu' => Pendaftaran::where('id_user', $user->id_user)
                    ->where('status_pendaftaran', Pendaftaran::MENUNGGU)->count(),
            ],
            'dokter' => $user->dokter ? [
                'Jadwal praktik' => JadwalDokter::where('id_dokter', $user->dokter->id_dokter)->count(),
                'Pasien terdaftar' => Pendaftaran::whereIn(
                    'id_jadwal',
                    JadwalDokter::where('id_dokter', $user->dokter->id_dokter)->select('id_jadwal')
                )->count(),
            ] : [],
            default => [],
        };

        return view('profil.index', compact('user', 'ringkasan'));
    }

    // Ubah data diri (role, spesialisasi & status dokter tidak bisa diubah sendiri)
    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validateWithBag('profil', [
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('user', 'email')->ignore($user->id_user, 'id_user')],
            // Hanya angka (disimpan sebagai teks agar angka 0 di depan tidak hilang)
            'no_telepon' => ['nullable', 'digits_between:9,15'],
            'alamat' => ['nullable', 'string'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
        ], [
            'required' => ':attribute wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'no_telepon.digits_between' => 'No. telepon hanya boleh berisi angka (9 sampai 15 digit).',
            'in' => ':attribute tidak valid.',
            'max' => ':attribute terlalu panjang.',
        ], [
            'nama' => 'Nama',
            'email' => 'Email',
            'no_telepon' => 'No. telepon',
            'jenis_kelamin' => 'Jenis kelamin',
        ]);

        $user->update($data);

        return redirect()->route('profil.show')->with('success', 'Profil berhasil diperbarui.');
    }

    // Ganti password: wajib isi password lama
    public function updatePassword(Request $request)
    {
        $request->validateWithBag('password', [
            'password_lama' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'different:password_lama', Password::min(8)->letters()->numbers()],
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_lama.current_password' => 'Password lama tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.different' => 'Password baru harus berbeda dari password lama.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.letters' => 'Password baru harus mengandung huruf.',
            'password.numbers' => 'Password baru harus mengandung angka.',
        ]);

        $user = $request->user();
        $user->password = Hash::make($request->password);
        $user->save();

        // Ganti session id supaya session lama tidak bisa dipakai ulang
        $request->session()->regenerate();

        return redirect()->route('profil.show')->with('success', 'Password berhasil diganti.');
    }
}
