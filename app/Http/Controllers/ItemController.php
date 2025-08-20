<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use Illuminate\Support\Facades\Validator;

class ItemController extends Controller
{
    /**
     * Display a listing of items (redirect to manage categories)
     */
    public function index()
    {
        return redirect()->route('superadmin.manage.categories');
    }

    /**
     * Show the form for creating a new item (redirect to manage categories)
     */
    public function create()
    {
        return redirect()->route('superadmin.manage.categories');
    }

    /**
     * Store a newly created item in storage
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:items,name',
            'code' => 'required|string|max:10|unique:items,code'
        ]);

        Item::create([
            'name' => $request->name,
            'code' => strtoupper($request->code)
        ]);

        return redirect()->route('superadmin.manage.categories')
            ->with('success', 'Item code berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified item (redirect to manage categories)
     */
    public function edit($id)
    {
        return redirect()->route('superadmin.manage.categories');
    }

    /**
     * Update the specified item in storage
     */
    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255|unique:items,name,' . $id,
            'code' => 'required|string|max:10|unique:items,code,' . $id
        ]);

        $item->update([
            'name' => $request->name,
            'code' => strtoupper($request->code)
        ]);

        return redirect()->route('superadmin.manage.categories')
            ->with('success', 'Item code berhasil diperbarui!');
    }

    /**
     * Remove the specified item from storage
     */
    public function destroy($id)
    {
        $item = Item::findOrFail($id);
        
        // Check if item is being used in reports or assets
        if ($item->reports()->count() > 0 || $item->assets()->count() > 0) {
            return redirect()->route('superadmin.manage.categories')
                ->with('error', 'Item tidak dapat dihapus karena masih digunakan dalam laporan atau asset!');
        }
        
        $item->delete();
        
        return redirect()->route('superadmin.manage.categories')
            ->with('success', 'Item code berhasil dihapus!');
    }
}