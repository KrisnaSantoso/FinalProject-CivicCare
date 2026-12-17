<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index()
    {
        $menunggu = Report::where('status', 'menunggu')->count();
        $diproses = Report::where('status', 'diproses')->count();
        $selesai  = Report::where('status', 'selesai')->count();

        return view('dashboard.index', compact('menunggu', 'diproses', 'selesai'));
    }

    public function exportPdf()
    {
        $reports = Report::with(['user', 'category'])->latest()->get();
        $pdf = Pdf::loadView('dashboard.pdf', compact('reports'));
        return $pdf->download('laporan-civiccare.pdf');
    }
}
