<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Category;
use Illuminate\Http\Request;

class FeedController extends Controller
{
    public function index(Request $request)
    {
        $query = Report::with(['user', 'category'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reports = $query->paginate(10)->withQueryString();
        $categories = Category::all();

        $totalLaporan = Report::count();
        $totalSelesai = Report::where('status', 'selesai')->count();

        // Data semua laporan yang memiliki koordinat GPS untuk Peta Sebaran
        $mapReports = Report::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get(['id', 'title', 'location', 'status', 'latitude', 'longitude']);

        // Data 3 laporan terbaru untuk Aktivitas Terbaru
        $recentReports = Report::with('user')->latest()->take(3)->get();

        return view('feed.index', compact(
            'reports',
            'categories',
            'totalLaporan',
            'totalSelesai',
            'mapReports',
            'recentReports'
        ));
    }

    public function show(Report $report)
    {
        $report->load(['user', 'category']);
        return view('feed.show', compact('report'));
    }
}
