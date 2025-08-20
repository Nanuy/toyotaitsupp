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
            // Drop kolom type enum
            $table->dropColumn('type');
            
            // Tambah foreign key ke items
            $table->unsignedBigInteger('item_id')->after('serial_number');
            $table->foreign('item_id')->references('id')->on('items')->onDelete('restrict');
            $table->index('item_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            // Drop foreign key dan kolom item_id
            $table->dropForeign(['item_id']);
            $table->dropIndex(['item_id']);
            $table->dropColumn('item_id');
            
            // Kembalikan kolom type enum
            $table->enum('type', [
                'PRN', 'CPU', 'MON', 'LAP', 'NET', 'SRV', 'UPS', 'SCN', 'TEL', 'OTH'
            ])->after('serial_number');
        });
    }
};