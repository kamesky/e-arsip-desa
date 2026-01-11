<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dokumen;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome');
    }
    
    public function dashboard()
    {
        // Ambil statistik dokumen yang aktif
        $totalDokumen = Dokumen::where('status', 'aktif')->count();
        $countPDF = Dokumen::where('status', 'aktif')->where('jenis_file', 'pdf')->count();
        $countWord = Dokumen::where('status', 'aktif')->whereIn('jenis_file', ['doc', 'docx'])->count();
        $countExcel = Dokumen::where('status', 'aktif')->whereIn('jenis_file', ['xls', 'xlsx'])->count();
        $countImage = Dokumen::where('status', 'aktif')->whereIn('jenis_file', ['jpg', 'jpeg', 'png'])->count();
        
        // Ambil aktivitas terbaru (5 dokumen terakhir)
        $recentActivities = Dokumen::where('status', 'aktif')
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();
        
        return view('dashboard', compact(
            'totalDokumen',
            'countPDF',
            'countWord',
            'countExcel',
            'countImage',
            'recentActivities'
        ));
    }
}