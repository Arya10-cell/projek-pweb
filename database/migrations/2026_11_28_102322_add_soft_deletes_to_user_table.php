<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    // Lewati kalau kolomnya sudah ada (mis. sudah dibuat di create_user_table)
    if (Schema::hasColumn('user', 'deleted_at')) {
        return;
    }

    Schema::table('user', function (Blueprint $table) {
        $table->softDeletes();
    });
}

public function down(): void
{
    Schema::table('user', function (Blueprint $table) {
        $table->dropSoftDeletes();
    });
}
};
