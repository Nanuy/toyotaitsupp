<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Item;
use App\Models\Location;
use App\Models\User;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_code',
        'asset_number', 
        'name',
        'division',  // Added by migration
        'brand',
        'model',
        'serial_number',
        'item_id',  // This should be item_id, not type
        'specifications',
        'condition',
        'purchase_date',
        'purchase_price',
        'supplier',
        'warranty_period',
        'warranty_end',  // Renamed from warranty_expiry
        'location_id',
        'status',
        'assigned_user',  // Changed from assigned_to
        'notes',
        'image'
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'warranty_end' => 'date',  // Changed from warranty_expiry
        'purchase_price' => 'decimal:2',
    ];

    // Relationship with Item (replaces hardcoded enum)
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    // Relationship with Location
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    // Hapus kedua method ini karena assigned_user sekarang adalah string field
    // public function assignedUser()
    // {
    //     return $this->belongsTo(User::class, 'assigned_to');
    // }
    
    // public function user()
    // {
    //     return $this->belongsTo(User::class, 'assigned_to');
    // }

    // Generate unique asset code based on item type and location
    public static function generateAssetCode($itemId, $locationId)
    {
        $item = Item::find($itemId);
        $location = Location::find($locationId);
        
        if (!$item || !$location) {
            throw new \Exception('Item or Location not found');
        }

        $typeCode = $item->code; // Get from items table (PRN, CPU, etc.)
        $locationCode = $location->branch_code ?? '01'; // Get from locations table
        
        // Find the next sequential number for this type and location
        $lastAsset = self::where('asset_code', 'like', $typeCode . '-' . $locationCode . '-%')
                         ->orderBy('asset_code', 'desc')
                         ->first();
        
        if ($lastAsset) {
            // Extract the last number and increment
            $lastNumber = (int) substr($lastAsset->asset_code, -6);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        
        // Format: PRN-01-000001
        return $typeCode . '-' . $locationCode . '-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }

    // Boot method to auto-generate asset code
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($asset) {
            if (empty($asset->asset_code)) {
                $asset->asset_code = self::generateAssetCode($asset->item_id, $asset->location_id);
            }
        });
    }

    // Scope for filtering by status
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByLocation($query, $locationId)
    {
        return $query->where('location_id', $locationId);
    }

    public function scopeByType($query, $itemId)
    {
        return $query->where('item_id', $itemId);
    }
}