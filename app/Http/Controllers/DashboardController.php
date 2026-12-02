<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\ServiceOrder;
use App\Models\Sparepart;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = null;

        try {
            $response = Http::timeout(2)->acceptJson()->get(url('/api/stats'));
            if ($response->successful()) {
                $stats = $response->json();
            }
        } catch (\Throwable $e) {
            // Fallback otomatis jika server single-thread lokal tidak menerima loopback request
        }

        if (! $stats) {
            $stats = [
                'total_sparepart' => Sparepart::count(),
                'total_pelanggan' => Customer::where('status', 'aktif')->count(),
                'servis_aktif' => ServiceOrder::where('status', 'dikerjakan')->count(),
                'total_pendapatan' => (int) ServiceOrder::whereIn('status', ['selesai', 'dibayar'])->sum('total_harga'),
            ];
        }

        $recentOrders = ServiceOrder::with(['customer', 'user'])
            ->latest()
            ->take(5)
            ->get();

        $lowStockParts = Sparepart::with('category')
            ->where('stok', '<=', 5)
            ->orderBy('stok')
            ->get();

        return view('dashboard.index', compact('stats', 'recentOrders', 'lowStockParts'));
    }
}