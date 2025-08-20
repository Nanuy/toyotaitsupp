<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;
use App\Models\User;
use App\Models\Item;
use App\Models\ReportDetail;
use App\Models\Signature;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Models\Location;

class SuperadminController extends Controller
{
    /**
     * Menampilkan semua laporan untuk superadmin
     */
    public function showReports()
    {
        $reports = Report::with(['item', 'location', 'itSupports', 'details'])
            ->get();

        return view('superadmin.reports', compact('reports'));
    }

    /**
     * Menampilkan detail laporan untuk superadmin
     */
    public function showReport($id)
    {
        $report = Report::with(['location', 'details.item', 'itSupports', 'signatures'])
                    ->findOrFail($id);

        $items = Item::orderBy('name')->get();
        $allITSupports = User::where('role', 'it_supp')->get();

        return view('superadmin.show', compact('report', 'items', 'allITSupports'));
    }
    
    /**
     * Menyimpan tanda tangan superadmin untuk laporan
     */
    public function storeSignature(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        
        // Validasi request
        if ($request->has('use_saved_signature') && $request->use_saved_signature == '1') {
            $request->validate([
                'use_saved_signature' => 'required|in:1',
            ]);
        } else {
            $request->validate([
                'signature' => 'required|string',
            ]);
        }

        $userId = Auth::id();
        $user = Auth::user();
        
        if ($user->role !== 'superadmin') {
            return response()->json([
                'status' => false,
                'message' => 'Anda tidak memiliki izin untuk menandatangani laporan ini.'
            ], 403);
        }

        // Tentukan path tanda tangan
        $filename = '';
        
        if ($request->has('use_saved_signature') && $request->use_saved_signature == '1') {
            if (!$user->signature_path) {
                return redirect()->back()->with('error', 'Anda belum memiliki tanda tangan tersimpan.');
            }
            $filename = $user->signature_path;
        } else {
            $base64Image = $request->signature;
            $image = str_replace('data:image/png;base64,', '', $base64Image);
            $image = str_replace(' ', '+', $image);
            $imageData = base64_decode($image);

            $filename = 'signatures/ttd_superadmin_' . $userId . '_report_' . $report->id . '.png';
            Storage::disk('public')->put($filename, $imageData);
            
            if (!$user->signature_path && $request->has('save_for_later') && $request->save_for_later == '1') {
                $user->signature_path = $filename;
                $user->save();
            }
        }

        // Selalu buat signature untuk kedua role (superadmin dan it_supp)
        // Signature sebagai IT Support
        Signature::updateOrCreate(
            [
                'report_id' => $report->id,
                'user_id' => $userId,
                'role' => 'it_supp',
            ],
            [
                'signature_path' => $filename,
                'signed_at' => now(),
            ]
        );
        
        // Signature sebagai IT Manager/Superadmin
        Signature::updateOrCreate(
            [
                'report_id' => $report->id,
                'user_id' => $userId,
                'role' => 'superadmin',
            ],
            [
                'signature_path' => $filename,
                'signed_at' => now(),
            ]
        );
        
        return redirect()->back()->with('success', 'Tanda tangan berhasil disimpan sebagai IT Support dan IT Manager.');
    }
    
    /**
     * Generate PDF surat tugas untuk superadmin
     * Tanpa validasi tanggal surat jalan
     */
    public function generateSuratTugas($id)
    {
        $report = Report::with(['item', 'location', 'itSupports', 'signatures'])->findOrFail($id);
        
        // Jika tanggal surat jalan belum diisi, gunakan tanggal hari ini
        if (!$report->surat_jalan_date) {
            $report->surat_jalan_date = Carbon::now()->format('Y-m-d');
        }
        
        // Format tanggal untuk ditampilkan di surat
        $tanggalSurat = Carbon::parse($report->surat_jalan_date)->translatedFormat('d F Y');
            
        $signatures = $report->signatures->keyBy('role');

        $pdf = Pdf::loadView('it_support.surat', [
            'report' => $report,
            'signatures' => $signatures,
            'tanggalSurat' => $tanggalSurat
        ]);

        return $pdf->stream('surat_tugas.pdf');
    }
    
    /**
     * Menampilkan halaman manajemen kategori dan cabang
     */
    public function manageData()
    {
        $items = Item::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        
        return view('superadmin.manage-data', compact('items', 'locations'));
    }
    
    /**
     * Menampilkan halaman manajemen kategori
     */
    public function manageCategories()
    {
        $items = Item::orderBy('name')->get();
        
        return view('superadmin.manage-categories', compact('items'));
    }
    
    /**
     * Menampilkan halaman manajemen cabang
     */
    public function manageBranches()
    {
        $locations = Location::orderBy('name')->get();
        
        return view('superadmin.manage-branches', compact('locations'));
    }
    
    /**
     * Menyimpan cabang baru
     */
    public function storeBranch(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:locations,name',
            'category' => 'required|in:SJM,Non SJM',
            'branch_code' => 'nullable|string|max:10|unique:locations,branch_code'
        ]);
        
        Location::create([
            'name' => $request->name,
            'category' => $request->category,
            'branch_code' => $request->branch_code
        ]);
        
        return redirect()->back()->with('success', 'Cabang berhasil ditambahkan!');
    }
    
    public function updateBranch(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:locations,name,' . $id,
            'category' => 'required|in:SJM,Non SJM',
            'branch_code' => 'nullable|string|max:10|unique:locations,branch_code,' . $id
        ]);
        
        $location = Location::findOrFail($id);
        $location->update([
            'name' => $request->name,
            'category' => $request->category,
            'branch_code' => $request->branch_code
        ]);
        
        return redirect()->back()->with('success', 'Cabang berhasil diperbarui!');
    }
    
    /**
     * Menyimpan kategori baru
     */
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:items,name'
        ]);
        
        Item::create([
            'name' => $request->name
        ]);
        
        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan!');
    }
    
    /**
     * Menyimpan cabang baru
     */
    
    
    /**
     * Menghapus kategori
     */
    public function deleteCategory($id)
    {
        $item = Item::findOrFail($id);
        
        // Cek apakah kategori masih digunakan dalam laporan
        if ($item->reports()->count() > 0) {
            return redirect()->back()->with('error', 'Kategori tidak dapat dihapus karena masih digunakan dalam laporan!');
        }
        
        $item->delete();
        return redirect()->back()->with('success', 'Kategori berhasil dihapus!');
    }
    
    /**
     * Mengupdate kategori
     */
    public function updateCategory(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:items,name,' . $id
        ]);
        
        $item = Item::findOrFail($id);
        $item->update([
            'name' => $request->name
        ]);
        
        return redirect()->back()->with('success', 'Kategori berhasil diperbarui!');
    }
    
    
    /**
     * Menghapus cabang
     */
    public function deleteBranch($id)
    {
        $location = Location::findOrFail($id);
        
        // Cek apakah cabang masih digunakan dalam laporan
        if ($location->reports()->count() > 0) {
            return redirect()->back()->with('error', 'Cabang tidak dapat dihapus karena masih digunakan dalam laporan!');
        }
        
        $location->delete();
        return redirect()->back()->with('success', 'Cabang berhasil dihapus!');
    }

    /**
     * Superadmin menerima laporan dan otomatis assign sebagai IT Support
     */
    public function acceptReport(Request $request, $id)
    {
        $report = Report::findOrFail($id);
    
        if ($report->status !== 'waiting') {
            return back()->with('error', 'Laporan sudah diambil.');
        }
    
        $report->status = 'accepted';
        $report->save();
    
        // Tambah superadmin sebagai IT Support yang menangani
        $report->itSupports()->attach(Auth::id());
    
        return back()->with('success', 'Laporan berhasil diterima oleh Superadmin.');
    }

    /**
     * Tampilkan halaman form pemeriksaan perangkat IT untuk superadmin
     */
    public function showFormPemeriksaan($id)
    {
        $report = Report::findOrFail($id);
        
        // Verifikasi akses - superadmin bisa akses semua laporan yang accepted
        if ($report->status !== 'accepted') {
            return redirect()->back()->with('error', 'Laporan belum diterima.');
        }
        
        return view('superadmin.form_pemeriksaan', compact('report'));
    }

    /**
     * Generate Surat Pemeriksaan Perangkat IT untuk superadmin
     */
    public function generateSuratPemeriksaan($id)
    {
        $report = Report::with(['item', 'location', 'itSupports', 'signatures', 'details', 'inspection'])->findOrFail($id);
    
        if ($report->status !== 'accepted') {
            return back()->with('error', 'Surat pemeriksaan hanya bisa dicetak setelah laporan di-accept.');
        }
    
        // Cek apakah data inspection sudah lengkap
        if (!$report->inspection || !$report->inspection->merek_tipe || !$report->inspection->dampak_ditimbulkan || !$report->inspection->tindakan_dilakukan || !$report->inspection->rekomendasi_teknis || !$report->inspection->spesifikasi_pengadaan) {
            return back()->with('error', 'Data pemeriksaan belum lengkap. Silakan lengkapi form pemeriksaan terlebih dahulu.');
        }
    
        // Generate nomor surat berdasarkan urutan bulan
        $currentMonth = now()->month;
        $currentYear = now()->year;
    
        $monthlyCount = Report::whereMonth('created_at', $currentMonth)
            ->whereYear('created_at', $currentYear)
            ->orderBy('created_at')
            ->pluck('id');
        
        $currentIndex = $monthlyCount->search($report->id) + 1;
        $bulan = str_pad($currentMonth, 2, '0', STR_PAD_LEFT);
        $tahun = $currentYear;
    
        // Tentukan kode cabang berdasarkan location
        $branchCode = $report->location->branch_code ?? 'HO';
        
        $tanggalSurat = now()->translatedFormat('d F Y');
        $signatures = $report->signatures->keyBy('role');
    
        $pdf = Pdf::loadView('superadmin.surat_pemeriksaan', [
            'report' => $report,
            'signatures' => $signatures,
            'tanggalSurat' => $tanggalSurat,
            'currentIndex' => $currentIndex,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'branchCode' => $branchCode
        ]);
    
        return $pdf->stream('surat_pemeriksaan_' . $report->id . '.pdf');
    }

    /**
     * Simpan data pemeriksaan untuk superadmin
     */
    public function storeInspectionData(Request $request, $id)
    {
        $request->validate([
            'merek_tipe' => 'nullable|string|max:255',
            'dampak_ditimbulkan' => 'nullable|string',
            'tindakan_dilakukan' => 'nullable|string',
            'rekomendasi_teknis' => 'nullable|string',
            'spesifikasi_pengadaan' => 'nullable|string|max:255',
        ]);
    
        $report = Report::findOrFail($id);
        
        // Superadmin dapat mengupdate data pemeriksaan untuk semua laporan yang accepted
        if ($report->status !== 'accepted') {
            return redirect()->back()->with('error', 'Laporan belum diterima.');
        }
    
        // Simpan atau update data inspection
        $inspection = $report->inspection()->updateOrCreate(
            ['report_id' => $report->id],
            [
                'merek_tipe' => $request->merek_tipe,
                'dampak_ditimbulkan' => $request->dampak_ditimbulkan,
                'tindakan_dilakukan' => $request->tindakan_dilakukan,
                'rekomendasi_teknis' => $request->rekomendasi_teknis,
                'spesifikasi_pengadaan' => $request->spesifikasi_pengadaan,
                'inspector_id' => auth()->id(),
                'inspection_date' => now(),
                'status' => 'completed'
            ]
        );
    
        return redirect()->back()->with('success', 'Data pemeriksaan berhasil disimpan.');
    }
}