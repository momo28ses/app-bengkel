<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceOrderResource;
use App\Models\ServiceOrder;

class ServiceOrderController extends Controller
{
    public function index()
    {
        $orders = ServiceOrder::with(['customer', 'user', 'serviceItems.sparepart'])
            ->latest()
            ->paginate(10);

        return ServiceOrderResource::collection($orders);
    }

    public function show(string $id)
    {
        $order = ServiceOrder::with(['customer', 'user', 'serviceItems.sparepart'])->findOrFail($id);

        return new ServiceOrderResource($order);
    }

    public function selesaikan(string $id)
    {
        $order = ServiceOrder::with(['customer', 'user', 'serviceItems.sparepart'])->findOrFail($id);

        $order->update([
            'status' => 'selesai',
            'tanggal_selesai' => now()->toDateString(),
        ]);

        return new ServiceOrderResource($order);
    }
}