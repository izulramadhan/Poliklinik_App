<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daftar_poli', function (Blueprint $table): void {
            $table->date('tanggal_periksa')->nullable();
            $table->index(['id_jadwal', 'tanggal_periksa']);
        });
    }

    public function down(): void
    {
        Schema::table('daftar_poli', function (Blueprint $table): void {
            $table->dropIndex(['id_jadwal', 'tanggal_periksa']);
            $table->dropColumn('tanggal_periksa');
        });
    }
};
