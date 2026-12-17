<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        abort_if(auth()->user()->role !== 'admin', 403);
        $reports = Report::with(['user', 'category'])->latest()->get();
        return view('admin.reports.index', compact('reports'));
    }

    public function updateStatus(Request $request, Report $report)
    {
        abort_if(auth()->user()->role !== 'admin', 403);
        $data = $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai',
            'admin_note' => 'nullable|string',
        ]);

        $report->update($data);
        return back()->with('success', 'Status laporan berhasil diperbarui.');
    }

    public function destroy(Report $report)
    {
        abort_if(auth()->user()->role !== 'admin', 403);
        $report->delete();
        return back()->with('success', 'Laporan berhasil dihapus.');
    }
}

// admin status