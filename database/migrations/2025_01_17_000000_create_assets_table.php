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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('asset_code', 20)->unique(); // Kode unik asset (PRN-01-012345)
            $table->string('asset_number', 50)->nullable(); // Nomor asset internal
            $table->string('name'); // Nama asset
            $table->string('brand')->nullable(); // Merk
            $table->string('model')->nullable(); // Model/Tipe
            $table->string('serial_number')->nullable(); // Serial number
            $table->enum('type', [
                'PRN', // Printer
                'CPU', // Computer/CPU
                'MON', // Monitor
                'LAP', // Laptop
                'NET', // Network Equipment
                'SRV', // Server
                'UPS', // UPS
                'SCN', // Scanner
                'TEL', // Telephone
                'OTH'  // Others
            ]); // Jenis asset
            $table->text('specifications')->nullable(); // Spesifikasi detail
            $table->enum('condition', ['excellent', 'good', 'fair', 'poor', 'broken'])->default('good'); // Kondisi
            $table->date('purchase_date')->nullable(); // Tanggal pembelian
            $table->decimal('purchase_price', 15, 2)->nullable(); // Harga pembelian
            $table->string('supplier')->nullable(); // Supplier/Vendor
            $table->string('warranty_period')->nullable(); // Periode garansi
            $table->date('warranty_expiry')->nullable(); // Tanggal berakhir garansi
            $table->unsignedBigInteger('location_id'); // Lokasi asset
            $table->unsignedBigInteger('assigned_to')->nullable(); // User yang menggunakan
            $table->enum('status', ['active', 'inactive', 'maintenance', 'disposed'])->default('active'); // Status
            $table->text('notes')->nullable(); // Catatan tambahan
            $table->string('image')->nullable(); // Foto asset
            $table->timestamps();
            
            // Foreign key constraints
            $table->foreign('location_id')->references('id')->on('locations')->onDelete('restrict');
            $table->foreign('assigned_to')->references('id')->on('users')->onDelete('set null');
            
            // Indexes untuk performa
            $table->index('asset_code');
            $table->index('type');
            $table->index('status');
            $table->index('location_id');
            $table->index('assigned_to');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};