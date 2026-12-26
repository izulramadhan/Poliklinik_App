<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obat', function (Blueprint $table): void {
            $table->unsignedInteger('stok')->default(0);
        });

        Schema::table('detail_periksa', function (Blueprint $table): void {
            $table->unsignedInteger('jumlah')->default(1);
        });

        Schema::create('mutasi_stok_obat', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('id_obat')->constrained('obat')->restrictOnDelete();
            $table->foreignId('id_user')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('id_periksa')->nullable()->constrained('periksa')->nullOnDelete();
            $table->enum('jenis', ['masuk', 'keluar']);
            $table->unsignedInteger('jumlah');
            $table->unsignedInteger('stok_sebelum');
            $table->unsignedInteger('stok_sesudah');
            $table->string('keterangan');
            $table->timestamps();
            $table->index(['id_obat', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mutasi_stok_obat');
        Schema::table('detail_periksa', function (Blueprint $table): void {
            $table->dropColumn('jumlah');
        });
        Schema::table('obat', function (Blueprint $table): void {
            $table->dropColumn('stok');
        });
    }
};
