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
        'status_persetujuan',
        'disetujui_pada',
        'alasan_penolakan',
    ];

    /** Urutan sesuai Carbon::dayOfWeek (0 = Minggu), sama dengan enum kolom hari. */
    public const HARI = ['minggu', 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];

    protected function casts(): array
    {
        return [
            'disetujui_pada' => 'datetime',
        ];
    }

    /**
     * Kalau admin mengubah isi jadwal (hari, jam, poli, dokter, kuota_pasien),
     * jadwal otomatis kembali "menunggu" dan harus disetujui ulang oleh dokter.
     */
    protected static function booted(): void
    {
        static::updating(function (self $jadwal) {
            $isiBerubah = $jadwal->isDirty(['id_dokter', 'id_poli', 'hari', 'jam_mulai', 'jam_selesai', 'kuota_pasien']);

            if ($isiBerubah && ! $jadwal->isDirty('status_persetujuan')) {
                $jadwal->status_persetujuan = 'menunggu';
                $jadwal->disetujui_pada = null;
                $jadwal->alasan_penolakan = null;
            }
        });
    }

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

    // Jadwal milik dokter yang sedang login ($idUser = auth()->id())
    public function scopeMilikDokter($query, $idUser)
    {
        return $query->whereHas('dokter', fn ($q) => $q->where('id_user', $idUser));
    }

    // Hanya jadwal yang sudah disetujui dokter. Pakai ini di halaman pendaftaran pasien.
    public function scopeDisetujui($query)
    {
        return $query->where('status_persetujuan', 'disetujui');
    }

    // Jadwal yang boleh dipilih untuk pendaftaran: sudah disetujui dan dokternya aktif
    public function scopeBisaDidaftar($query)
    {
        return $query->disetujui()->whereHas('dokter', fn ($q) => $q->where('status', 'aktif'));
    }

    /** Nama hari (format tabel) dari sebuah tanggal. */
    public static function hariDari(CarbonInterface $tanggal): string
    {
        return self::HARI[$tanggal->dayOfWeek];
    }

    /** Apakah jadwal ini berlaku di tanggal tersebut. */
    public function berlakuPada(CarbonInterface $tanggal): bool
    {
        return strtolower($this->hari) === self::hariDari($tanggal);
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