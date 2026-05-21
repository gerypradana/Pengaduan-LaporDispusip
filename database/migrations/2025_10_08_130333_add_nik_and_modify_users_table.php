<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom NIK dan Role
     * NIK digunakan untuk login (unique)
     * Email tetap ada tapi tidak wajib diisi
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambah kolom NIK (16 digit)
            $table->string('nik', 16)->unique()->after('id');
            
            // Tambah kolom role
            $table->enum('role', ['user', 'admin', 'super_admin'])
                  ->default('user')
                  ->after('email');
            
            // Ubah email menjadi nullable (tidak wajib)
            $table->string('email')->nullable()->change();
        });
    }

    /**
     * Rollback migration
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['nik']);
            $table->dropColumn(['nik', 'role']);
            $table->string('email')->nullable(false)->change();
        });
    }
};