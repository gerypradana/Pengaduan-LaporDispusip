<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Struktur tabel reports
     * Menyimpan semua data pengaduan masyarakat
     */
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke user (pelapor)
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade'); // Jika user dihapus, laporan ikut terhapus
            
            // Data laporan
            $table->string('judul', 200); // Judul singkat laporan
            $table->text('isi'); // Isi/deskripsi lengkap laporan
            $table->string('lokasi', 255); // Lokasi kejadian
            $table->string('bukti_foto')->nullable(); // Path foto bukti (opsional)
            
            // Status laporan: baru, diproses, selesai
            $table->enum('status', ['baru', 'diproses', 'selesai'])
                  ->default('baru');
            
            // Tanggapan dari admin (nullable karena bisa belum ditanggapi)
            $table->text('tanggapan')->nullable();
            $table->foreignId('admin_id')->nullable() // Admin yang menanggapi
                  ->constrained('users')
                  ->onDelete('set null'); // Jika admin dihapus, admin_id jadi null
            $table->timestamp('tanggapan_at')->nullable(); // Waktu ditanggapi
            
            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Rollback migration
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};