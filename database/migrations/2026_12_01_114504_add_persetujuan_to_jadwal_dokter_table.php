<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_dokter', function (Blueprint $table) {
            $table->enum('status_persetujuan', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->timestamp('disetujui_pada')->nullable();
            $table->text('alasan_penolakan')->nullable();
        });

        // Jadwal yang sudah ada sebelum fitur ini dianggap sudah disetujui,
        // supaya data lama tidak hilang dari daftar.
        DB::table('jadwal_dokter')->update([
            'status_persetujuan' => 'disetujui',
            'disetujui_pada' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::table('jadwal_dokter', function (Blueprint $table) {
            $table->dropColumn(['status_persetujuan', 'disetujui_pada', 'alasan_penolakan']);
        });
    }
};