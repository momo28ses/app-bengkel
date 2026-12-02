<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\ServiceOrder;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServiceOrderController extends Controller
{
    public function index()
    {
        $orders = ServiceOrder::with(['customer', 'user', 'serviceItems.sparepart'])
            ->latest()
            ->paginate(10);

        return view('service_orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::where('status', 'aktif')->get();
        $spareparts = Sparepart::with('category')->where('stok', '>', 0)->get();

        return view('service_orders.create', compact('customers', 'spareparts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|integer|exists:customers,id',
            'keluhan' => 'required|string',
            'biaya_jasa' => 'required|integer|min:0',
            'tanggal_masuk' => 'required|date',
            'sparepart_ids' => 'nullable|array',
            'sparepart_ids.*' => 'integer|exists:spareparts,id',
            'quantities' => 'nullable|array',
        ], [
            'customer_id.required' => 'Pelanggan wajib dipilih.',
            'keluhan.required' => 'Keluhan kendaraan wajib diisi.',
            'biaya_jasa.required' => 'Biaya jasa servis wajib diisi.',
            'biaya_jasa.min' => 'Biaya jasa tidak boleh minus.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
        ]);

        return DB::transaction(function () use ($validated, $request) {
            $totalSparepart = 0;
            $itemsToInsert = [];

            foreach ($validated['sparepart_ids'] ?? [] as $partId) {
                $qty = max(1, (int) ($request->input("quantities.{$partId}", 1)));
                $part = Sparepart::lockForUpdate()->findOrFail($partId);

                if ($part->stok < $qty) {
                    return back()
                        ->withErrors(['sparepart_ids' => "Stok {$part->nama_part} tidak mencukupi (sisa: {$part->stok})."])
                        ->withInput();
                }

                $subtotal = $part->harga * $qty;
                $totalSparepart += $subtotal;

                $itemsToInsert[] = [
                    'part' => $part,
                    'jumlah' => $qty,
                    'subtotal' => $subtotal,
                ];
            }

            // Menggunakan user yang sedang login, atau membuat akun kasir default sementara sebelum [P-8]
            $kasirId = auth()->id() ?? User::firstOrCreate(
                ['email' => 'kasir1@bengkel.id'],
                ['name' => 'Kasir 1', 'password' => bcrypt('password'), 'role' => 'kasir']
            )->id;

            $order = ServiceOrder::create([
                'no_invoice' => 'INV-'.now()->format('Ymd').'-'.rand(100, 999),
                'customer_id' => $validated['customer_id'],
                'user_id' => $kasirId,
                'keluhan' => $validated['keluhan'],
                'biaya_jasa' => $validated['biaya_jasa'],
                'total_harga' => $validated['biaya_jasa'] + $totalSparepart,
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'status' => 'dikerjakan',
            ]);

            foreach ($itemsToInsert as $item) {
                $order->serviceItems()->create([
                    'sparepart_id' => $item['part']->id,
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $item['subtotal'],
                ]);

                $item['part']->decrement('stok', $item['jumlah']);
            }

            return redirect()->route('service-orders.index')
                ->with('success', "Transaksi servis {$order->no_invoice} berhasil dibuat & stok diperbarui.");
        });
    }

    public function show(string $id)
    {
        $order = ServiceOrder::with(['customer', 'user', 'serviceItems.sparepart'])->findOrFail($id);

        return view('service_orders.show', compact('order'));
    }

    public function edit(string $id)
    {
        $order = ServiceOrder::with(['customer', 'user', 'serviceItems.sparepart'])->findOrFail($id);

        return view('service_orders.edit', compact('order'));
    }

    public function update(Request $request, string $id)
    {
        $order = ServiceOrder::findOrFail($id);

        $validated = $request->validate([
            'keluhan' => 'required|string',
            'biaya_jasa' => 'required|integer|min:0',
            'status' => 'required|in:dikerjakan,selesai,dibayar',
        ], [
            'keluhan.required' => 'Keluhan wajib diisi.',
            'biaya_jasa.required' => 'Biaya jasa wajib diisi.',
            'status.required' => 'Status servis wajib dipilih.',
        ]);

        $totalSparepart = $order->serviceItems()->sum('subtotal');
        $validated['total_harga'] = $validated['biaya_jasa'] + $totalSparepart;

        if (in_array($validated['status'], ['selesai', 'dibayar']) && ! $order->tanggal_selesai) {
            $validated['tanggal_selesai'] = now()->toDateString();
        }

        $order->update($validated);

        return redirect()->route('service-orders.index')
            ->with('success', "Transaksi {$order->no_invoice} berhasil diperbarui.");
    }

    public function selesaikan(string $id)
    {
        $order = ServiceOrder::findOrFail($id);

        $order->update([
            'status' => 'selesai',
            'tanggal_selesai' => now()->toDateString(),
        ]);

        return redirect()->route('service-orders.index')
            ->with('success', "Servis {$order->no_invoice} telah diselesaikan.");
    }

    public function destroy(string $id)
    {
        $order = ServiceOrder::with('serviceItems.sparepart')->findOrFail($id);

        DB::transaction(function () use ($order) {
            if ($order->status === 'dikerjakan') {
                foreach ($order->serviceItems as $item) {
                    $item->sparepart?->increment('stok', $item->jumlah);
                }
            }

            $order->serviceItems()->delete();
            $order->delete();
        });

        return redirect()->route('service-orders.index')
            ->with('success', 'Transaksi servis dihapus dan stok suku cadang dipulihkan.');
    }
}