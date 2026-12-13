<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';
    protected $primaryKey = 'id_pendaftaran';

    protected $fillable = [
        'id_user',
        'id_jadwal',
        'tanggal_pendaftaran',
        'status_pendaftaran',
        'tanggal_kunjungan',
        'keluhan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pendaftaran' => 'datetime',
            'tanggal_kunjungan' => 'date',
        ];
    }

    // Konstanta status pendaftaran (sesuai enum kolom status_pendaftaran di database)
    public const MENUNGGU     = 'menunggu';
    public const DIKONFIRMASI = 'dikonfirmasi'; // nomor antrean sudah terbit
    public const SELESAI      = 'selesai';
    public const BATAL        = 'batal';

    public const STATUS = [self::MENUNGGU, self::DIKONFIRMASI, self::SELESAI, self::BATAL];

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
        $status = strtolower(trim((string) $this->status_pendaftaran));

        if (! in_array($status, [self::MENUNGGU, self::DIKONFIRMASI], true)) {
            return false;
        }

        if ($this->tanggal_kunjungan
            && Carbon::parse($this->tanggal_kunjungan)->startOfDay()->lt(today())) {
            return false;
        }

        $antrean = $this->antrean;

        return ! $antrean || $antrean->status_antrean === Antrean::MENUNGGU;
    }
}