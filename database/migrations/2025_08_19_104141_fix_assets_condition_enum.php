<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // First, update any existing condition data to match new enum values
        DB::statement("UPDATE assets SET `condition` = 'baik' WHERE `condition` = 'good'");
        DB::statement("UPDATE assets SET `condition` = 'rusak' WHERE `condition` = 'poor' OR `condition` = 'broken'");
        DB::statement("UPDATE assets SET `condition` = 'maintenance' WHERE `condition` = 'fair'");
        
        // Update any existing status data to match new enum values
        DB::statement("UPDATE assets SET `status` = 'aktif' WHERE `status` = 'active'");
        DB::statement("UPDATE assets SET `status` = 'non_aktif' WHERE `status` = 'inactive'");
        DB::statement("UPDATE assets SET `status` = 'disposal' WHERE `status` = 'disposed'");
        // Note: 'maintenance' status stays the same
        
        // Then modify both enum columns
        DB::statement("ALTER TABLE assets MODIFY COLUMN `condition` ENUM('baik', 'rusak', 'maintenance') DEFAULT 'baik'");
        DB::statement("ALTER TABLE assets MODIFY COLUMN `status` ENUM('aktif', 'non_aktif', 'maintenance', 'disposal') DEFAULT 'aktif'");
    }

    public function down(): void
    {
        // Revert condition values back to English
        DB::statement("UPDATE assets SET `condition` = 'good' WHERE `condition` = 'baik'");
        DB::statement("UPDATE assets SET `condition` = 'poor' WHERE `condition` = 'rusak'");
        DB::statement("UPDATE assets SET `condition` = 'fair' WHERE `condition` = 'maintenance'");
        
        // Revert status values back to English
        DB::statement("UPDATE assets SET `status` = 'active' WHERE `status` = 'aktif'");
        DB::statement("UPDATE assets SET `status` = 'inactive' WHERE `status` = 'non_aktif'");
        DB::statement("UPDATE assets SET `status` = 'disposed' WHERE `status` = 'disposal'");
        // Note: 'maintenance' status stays the same
        
        // Revert enum definitions
        DB::statement("ALTER TABLE assets MODIFY COLUMN `condition` ENUM('excellent', 'good', 'fair', 'poor', 'broken') DEFAULT 'good'");
        DB::statement("ALTER TABLE assets MODIFY COLUMN `status` ENUM('active', 'inactive', 'maintenance', 'disposed') DEFAULT 'active'");
    }
};