<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * PENTING: Urutan update harus benar agar tidak bentrok!
     * 1. Ubah enum dulu untuk terima nilai baru
     * 2. Update data: admin → petugas dulu (agar tidak bentrok dengan super_admin → admin)
     * 3. Update data: super_admin → admin
     */
    public function up(): void
    {
        // Step 1: Ubah enum column untuk terima semua nilai (lama + baru)
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user', 'admin', 'super_admin', 'petugas') DEFAULT 'user'");

        // Step 2: Update admin → petugas (harus duluan!)
        DB::table('users')->where('role', 'admin')->update(['role' => 'petugas']);

        // Step 3: Update super_admin → admin
        DB::table('users')->where('role', 'super_admin')->update(['role' => 'admin']);

        // Step 4: Ubah enum ke nilai final (hapus super_admin)
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user', 'petugas', 'admin') DEFAULT 'user'");
    }

    /**
     * Rollback: kembalikan ke role lama
     */
    public function down(): void
    {
        // Step 1: Ubah enum untuk terima semua nilai
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user', 'admin', 'super_admin', 'petugas') DEFAULT 'user'");

        // Step 2: Update admin → super_admin (harus duluan!)
        DB::table('users')->where('role', 'admin')->update(['role' => 'super_admin']);

        // Step 3: Update petugas → admin
        DB::table('users')->where('role', 'petugas')->update(['role' => 'admin']);

        // Step 4: Ubah enum ke nilai original
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user', 'admin', 'super_admin') DEFAULT 'user'");
    }
};
