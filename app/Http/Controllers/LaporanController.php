<?php

namespace App\Http\Controllers;

use App\Http\Resources\ServiceOrderResource;
use App\Models\ServiceOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->query('status');
        $orders = [];

        try {
            $response = Http::timeout(2)->acceptJson()->get(url('/api/service-orders'));
            if ($response->successful()) {
                $orders = $response->json('data', []);
            }
        } catch (\Throwable $e) {
            // Fallback ke API Resource lokal
        }

        if (empty($orders)) {
            $records = ServiceOrder::with(['customer', 'user', 'serviceItems.sparepart'])
                ->latest()
                ->get();
            $orders = ServiceOrderResource::collection($records)->resolve();
        }

        if ($statusFilter && in_array($statusFilter, ['dikerjakan', 'selesai', 'dibayar'])) {
            $orders = array_values(array_filter($orders, fn ($item) => ($item['status'] ?? '') === $statusFilter));
        }

        $totalOmzet = array_sum(array_map(
            fn ($item) => in_array($item['status'] ?? '', ['selesai', 'dibayar']) ? (int) ($item['total_harga'] ?? 0) : 0,
            $orders
        ));

        return view('laporan.index', compact('orders', 'statusFilter', 'totalOmzet'));
    }
}