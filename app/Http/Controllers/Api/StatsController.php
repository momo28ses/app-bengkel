<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\ServiceOrder;
use App\Models\Sparepart;

class StatsController extends Controller
{
    public function index()
    {
        return response()->json([
            'total_sparepart' => Sparepart::count(),
            'total_pelanggan' => Customer::where('status', 'aktif')->count(),
            'servis_aktif' => ServiceOrder::where('status', 'dikerjakan')->count(),
            'total_pendapatan' => (int) ServiceOrder::whereIn('status', ['selesai', 'dibayar'])->sum('total_harga'),
        ]);
    }
}