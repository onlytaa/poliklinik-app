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
        Schema::table('daftar_poli', function (Blueprint $table) {
            $table->date('tanggal_jadwal')
                ->nullable()
                ->after('id_jadwal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    if (Schema::hasColumn('daftar_poli', 'tanggal_jadwal')) {
        Schema::table('daftar_poli', function (Blueprint $table) {
            $table->dropColumn('tanggal_jadwal');
        });
    }
}
};