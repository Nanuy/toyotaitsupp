<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\Item;
use App\Models\Location;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AssetController extends Controller
{
    /**
     * Display a listing of assets
     */
    public function index(Request $request)
    {
        $query = Asset::with(['item', 'location']);

        // Filter by category (item_id)
        if ($request->filled('item_id')) {
            $query->where('item_id', $request->item_id);
        }

        // Filter by location
        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('asset_code', 'like', '%' . $search . '%')
                  ->orWhere('name', 'like', '%' . $search . '%')
                  ->orWhere('brand', 'like', '%' . $search . '%')
                  ->orWhere('serial_number', 'like', '%' . $search . '%')
                  ->orWhereHas('item', function($q) use ($search) {
                      $q->where('name', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('location', function($q) use ($search) {
                      $q->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        $assets = $query->orderBy('created_at', 'desc')->get();
        
        // Get data for filter dropdowns
        $items = Item::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('superadmin.assets.index', compact('assets', 'items', 'locations'));
    }

    /**
     * Show the form for creating a new asset
     */
    public function create()
    {
        $items = Item::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $users = User::where('role', 'it_supp')->orderBy('name')->get();

        return view('superadmin.assets.create', compact('items', 'locations', 'users'));
    }

    /**
     * Store a newly created asset in storage
     */
    // Di method store dan update, ubah validasi:
    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'location_id' => 'required|exists:locations,id',
            'name' => 'required|string|max:255',
            'division' => 'nullable|string|max:255',  // Tambah validasi divisi
            'brand' => 'required|string|max:255',
            'serial_number' => 'nullable|string|max:255|unique:assets,serial_number',  // Ubah menjadi nullable
            'asset_number' => 'nullable|string|max:255|unique:assets,asset_number',
            'specs' => 'nullable|string',
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'warranty_end' => 'nullable|date',
            'condition' => 'required|in:baik,rusak,maintenance',
            'status' => 'required|in:aktif,non_aktif,disposal',
            'assigned_user' => 'nullable|string|max:255',  // Ganti assigned_to dengan assigned_user
            'notes' => 'nullable|string'
        ]);
        
        // Map 'specs' to 'specifications'
        $data = $request->all();
        if (isset($data['specs'])) {
            $data['specifications'] = $data['specs'];
            unset($data['specs']);
        }

        Asset::create($data);

        return redirect()->route('superadmin.assets.index')
            ->with('success', 'Asset berhasil ditambahkan!');
    }

    /**
     * Display the specified asset
     */
    public function show($id)
    {
        $asset = Asset::with(['item', 'location'])->findOrFail($id);

        return view('superadmin.assets.show', compact('asset'));
    }

    /**
     * Show the form for editing the specified asset
     */
    public function edit($id)
    {
        $asset = Asset::findOrFail($id);
        $items = Item::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $users = User::where('role', 'it_supp')->orderBy('name')->get();

        return view('superadmin.assets.edit', compact('asset', 'items', 'locations', 'users'));
    }

    /**
     * Update the specified asset in storage
     */
    public function update(Request $request, $id)
    {
        $asset = Asset::findOrFail($id);

        $request->validate([
            'item_id' => 'required|exists:items,id',
            'location_id' => 'required|exists:locations,id',
            'name' => 'required|string|max:255',
            'division' => 'nullable|string|max:255',  // Tambah validasi divisi
            'brand' => 'required|string|max:255',
            'serial_number' => 'nullable|string|max:255|unique:assets,serial_number,' . $id,  // Ubah menjadi nullable
            'asset_number' => 'nullable|string|max:255|unique:assets,asset_number,' . $id,
            'specs' => 'nullable|string',
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'warranty_end' => 'nullable|date',
            'condition' => 'required|in:baik,rusak,maintenance',
            'status' => 'required|in:aktif,non_aktif,disposal',
            'assigned_user' => 'nullable|string|max:255',  // Ganti assigned_to dengan assigned_user
            'notes' => 'nullable|string'
        ]);

        // Map 'specs' to 'specifications'
        $data = $request->all();
        if (isset($data['specs'])) {
            $data['specifications'] = $data['specs'];
            unset($data['specs']);
        }

        $asset->update($data);

        return redirect()->route('superadmin.assets.index')
            ->with('success', 'Asset berhasil diperbarui!');
    }

    /**
     * Remove the specified asset from storage
     */
    public function destroy($id)
    {
        $asset = Asset::findOrFail($id);
        
        // Check if asset is still in active use
        if ($asset->status === 'aktif') {
            return redirect()->back()
                ->with('error', 'Asset yang masih aktif tidak dapat dihapus!');
        }

        $asset->delete();

        return redirect()->route('superadmin.assets.index')
            ->with('success', 'Asset berhasil dihapus!');
    }

    /**
     * Generate asset report
     */
    public function report(Request $request)
    {
        $query = Asset::with(['item', 'location']);

        // Apply filters
        if ($request->filled('item_id')) {
            $query->where('item_id', $request->item_id);
        }

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $assets = $query->orderBy('created_at', 'desc')->get();
        $items = Item::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('superadmin.assets.report', compact('assets', 'items', 'locations'));
    }

    /**
     * Export assets to CSV
     */
    public function export(Request $request)
    {
        $query = Asset::with(['item', 'location']);

        // Apply same filters as report
        if ($request->filled('item_id')) {
            $query->where('item_id', $request->item_id);
        }

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $assets = $query->orderBy('created_at', 'desc')->get();

        $filename = 'assets_export_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($assets) {
            $file = fopen('php://output', 'w');
            
            // CSV Headers
            fputcsv($file, [
                'Asset Code',
                'Item Type', 
                'Brand',
                'Serial Number',
                'Asset Number',
                'Location',
                'Condition',
                'Status',
                'Assigned User',
                'Purchase Date',
                'Purchase Price',
                'Warranty End',
                'Created At'
            ]);

            // CSV Data
            foreach ($assets as $asset) {
                fputcsv($file, [
                    $asset->asset_code,
                    $asset->item ? $asset->item->name : '',
                    $asset->brand,
                    $asset->serial_number,
                    $asset->asset_number,
                    $asset->location ? $asset->location->name : '',
                    $asset->condition,
                    $asset->status,
                    $asset->assigned_user ?: '',
                    $asset->purchase_date ? $asset->purchase_date->format('Y-m-d') : '',
                    $asset->purchase_price,
                    $asset->warranty_end ? $asset->warranty_end->format('Y-m-d') : '',
                    $asset->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Generate printable label for asset
     */
    public function generateLabel($id)
    {
        $asset = Asset::with(['item', 'location'])->findOrFail($id);
        
        return view('superadmin.assets.label', compact('asset'));
    }
}