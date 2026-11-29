<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';
    protected $primaryKey = 'id_pendaftaran';

    public const MENUNGGU = 'menunggu';
    public const DIKONFIRMASI = 'dikonfirmasi';
    public const SELESAI = 'selesai';
    public const BATAL = 'batal';

    public const STATUS = [self::MENUNGGU, self::DIKONFIRMASI, self::SELESAI, self::BATAL];

    protected $fillable = [
        'id_user',
        'id_jadwal',
        'tanggal_pendaftaran',
        'tanggal_kunjungan',
        'keluhan',
        'status_pendaftaran',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pendaftaran' => 'date',
            'tanggal_kunjungan' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user')->withTrashed();
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalDokter::class, 'id_jadwal', 'id_jadwal');
    }

    public function antrean()
    {
        return $this->hasOne(Antrean::class, 'id_pendaftaran', 'id_pendaftaran');
    }

    /**
     * Pendaftaran boleh dibatalkan pasien kalau:
     * - statusnya masih menunggu / dikonfirmasi,
     * - tanggal kunjungannya belum lewat,
     * - nomor antreannya (kalau sudah ada) belum dipanggil.
     */
    public function bisaDibatalkan(): bool
    {
        if (! in_array($this->status_pendaftaran, [self::MENUNGGU, self::DIKONFIRMASI], true)) {
            return false;
        }

        if ($this->tanggal_kunjungan->lt(today())) {
            return false;
        }

        $antrean = $this->antrean;

        return ! $antrean || $antrean->status_antrean === 'menunggu';
    }
}
