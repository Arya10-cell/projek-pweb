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

    public const STATUS = [
        'menunggu'  => 'Menunggu',
        'dipanggil' => 'Dipanggil',
        'selesai'   => 'Selesai',
        'batal'     => 'Batal',
    ];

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
     * Pendaftaran hanya boleh dibatalkan selama statusnya masih "menunggu"
     * dan tanggal kunjungannya belum lewat.
     */
    public function bisaDibatalkan(): bool
    {
        if (strtolower(trim((string) $this->status_pendaftaran)) !== 'menunggu') {
            return false;
        }

        if ($this->tanggal_kunjungan
            && Carbon::parse($this->tanggal_kunjungan)->startOfDay()->lt(today())) {
            return false;
        }

        return true;
    }
}