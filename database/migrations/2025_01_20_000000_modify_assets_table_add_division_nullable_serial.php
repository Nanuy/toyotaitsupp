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
        Schema::table('assets', function (Blueprint $table) {
            // Tambah kolom divisi
            $table->string('division')->nullable()->after('name');
            
            // Ubah serial_number menjadi nullable (sudah nullable di migrasi asli)
            // Hapus foreign key constraint untuk assigned_to
            $table->dropForeign(['assigned_to']);
            
            // Ubah assigned_to menjadi string untuk input manual
            $table->dropColumn('assigned_to');
            $table->string('assigned_user')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            // Hapus kolom divisi
            $table->dropColumn('division');
            
            // Kembalikan assigned_to sebagai foreign key
            $table->dropColumn('assigned_user');
            $table->unsignedBigInteger('assigned_to')->nullable()->after('status');
            $table->foreign('assigned_to')->references('id')->on('users')->onDelete('set null');
        });
    }
};