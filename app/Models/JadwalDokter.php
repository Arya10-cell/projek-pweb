<?php

namespace App\Models;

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
}