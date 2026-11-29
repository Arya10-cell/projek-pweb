<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

class JadwalDokter extends Model
{
    protected $table = 'jadwal_dokter';
    protected $primaryKey = 'id_jadwal';

    protected $fillable = [
        'id_dokter',
        'id_poli',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'kuota_pasien',
    ];

    /** Urutan sesuai Carbon::dayOfWeek (0 = Minggu). */
    public const HARI = ['minggu', 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];

    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'id_dokter', 'id_dokter');
    }

    public function poli()
    {
        return $this->belongsTo(Poli::class, 'id_poli', 'id_poli');
    }

    public function pendaftaran()
    {
        return $this->hasMany(Pendaftaran::class, 'id_jadwal', 'id_jadwal');
    }

    /** Nama hari (format tabel) dari sebuah tanggal. */
    public static function hariDari(CarbonInterface $tanggal): string
    {
        return self::HARI[$tanggal->dayOfWeek];
    }

    /** Apakah jadwal ini berlaku di tanggal tersebut. */
    public function berlakuPada(CarbonInterface $tanggal): bool
    {
        return $this->hari === self::hariDari($tanggal);
    }

    /** Jumlah pendaftaran yang masih memakai kuota (selain yang batal). */
    public function jumlahTerisi(string $tanggal): int
    {
        return $this->pendaftaran()
            ->whereDate('tanggal_kunjungan', $tanggal)
            ->where('status_pendaftaran', '!=', Pendaftaran::BATAL)
            ->count();
    }

    /** Contoh: "Senin, 08:00–12:00". */
    public function getLabelWaktuAttribute(): string
    {
        return ucfirst($this->hari) . ', ' . substr($this->jam_mulai, 0, 5) . '–' . substr($this->jam_selesai, 0, 5);
    }
}
