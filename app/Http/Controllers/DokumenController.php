<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Http\Requests\StoreDokumenRequest;
use App\Http\Requests\UpdateDokumenRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Dokumen::with('user')->where('status', 'aktif');
        
        // Filter by kategori
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori', $request->kategori);
        }
        
        // Search
        if ($request->has('keyword') && $request->keyword != '') {
            $keyword = $request->keyword;
            $query->where(function($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                  ->orWhere('nomor_dokumen', 'like', "%{$keyword}%")
                  ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }
        
        $dokumens = $query->orderBy('created_at', 'desc')->paginate(10);
        
        // Statistics
        $totalDokumen = Dokumen::where('status', 'aktif')->count();
        $dokumenAktif = Dokumen::where('status', 'aktif')->count();
        $countPDF = Dokumen::where('status', 'aktif')->where('jenis_file', 'pdf')->count();
        $countWord = Dokumen::where('status', 'aktif')->whereIn('jenis_file', ['doc', 'docx'])->count();
        $countExcel = Dokumen::where('status', 'aktif')->whereIn('jenis_file', ['xls', 'xlsx'])->count();
        $countImage = Dokumen::where('status', 'aktif')->whereIn('jenis_file', ['jpg', 'jpeg', 'png'])->count();
        
        // Calculate total size
        $totalSize = Dokumen::where('status', 'aktif')->sum('file_size');
        $totalUkuran = $this->formatBytes($totalSize);
        
        return view('dokumen.index', compact(
            'dokumens', 
            'totalDokumen',
            'dokumenAktif',
            'countPDF',
            'countWord',
            'countExcel',
            'countImage',
            'totalUkuran'
        ));
    }

    public function create()
    {
        $kategoris = ['Surat', 'SK', 'Laporan', 'Peraturan', 'Lainnya'];
        
        // Recent uploads for sidebar
        $recentUploads = Dokumen::with('user')
            ->where('status', 'aktif')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        // Recent documents for preview
        $recentDocuments = Dokumen::where('status', 'aktif')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();
        
        return view('dokumen.create', compact('kategoris', 'recentUploads', 'recentDocuments'));
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        
        $bytes /= pow(1024, $pow);
        
        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    public function store(StoreDokumenRequest $request)
    {
        // Upload file
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('dokumens', $filename, 'public');
            
            // Simpan dokumen
            $dokumen = Dokumen::create([
                'judul' => $request->judul,
                'nomor_dokumen' => $request->nomor_dokumen,
                'kategori' => $request->kategori,
                'jenis_file' => $file->getClientOriginalExtension(),
                'file_path' => $path,
                'file_size' => $file->getSize(),
                'deskripsi' => $request->deskripsi,
                'status' => 'aktif',
                'tanggal_upload' => now(),
                'tanggal_dokumen' => $request->tanggal_dokumen,
                'user_id' => auth()->id(),
            ]);
            
            return redirect()->route('dokumen.index')
                ->with('success', 'Dokumen berhasil diupload!');
        }
        
        return back()->with('error', 'File tidak ditemukan!');
    }

    public function show(Dokumen $dokumen)
    {
        return view('dokumen.show', compact('dokumen'));
    }

    public function edit(Dokumen $dokumen)
    {
        $kategoris = ['Surat', 'SK', 'Laporan', 'Peraturan', 'Lainnya'];
        return view('dokumen.edit', compact('dokumen', 'kategoris'));
    }

    public function update(UpdateDokumenRequest $request, Dokumen $dokumen)
    {
        $data = $request->validated();
        
        // Jika ada file baru
        if ($request->hasFile('file')) {
            // Hapus file lama
            Storage::disk('public')->delete($dokumen->file_path);
            
            // Upload file baru
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('dokumens', $filename, 'public');
            
            $data['file_path'] = $path;
            $data['file_size'] = $file->getSize();
            $data['jenis_file'] = $file->getClientOriginalExtension();
        }
        
        $dokumen->update($data);
        
        return redirect()->route('dokumen.index')
            ->with('success', 'Dokumen berhasil diperbarui!');
    }

    public function destroy(Dokumen $dokumen)
    {
        // Hapus file dari storage
        Storage::disk('public')->delete($dokumen->file_path);
        
        // Hapus dari database
        $dokumen->delete();
        
        return redirect()->route('dokumen.index')
            ->with('success', 'Dokumen berhasil dihapus!');
    }

    public function download(Dokumen $dokumen)
    {
        $path = storage_path('app/public/' . $dokumen->file_path);
        
        if (file_exists($path)) {
            return response()->download($path);
        }
        
        return back()->with('error', 'File tidak ditemukan!');
    }

    public function preview(Dokumen $dokumen)
    {
        $path = storage_path('app/public/' . $dokumen->file_path);
        
        if (file_exists($path)) {
            return response()->file($path);
        }
        
        return back()->with('error', 'File tidak ditemukan!');
    }

    public function search(Request $request)
    {
        // Gunakan method index yang udah ada biar gak duplikat code
        return $this->index($request);
    }
}