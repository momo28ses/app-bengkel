<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CustomerResource;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::paginate(10);

        return CustomerResource::collection($customers);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'no_hp' => 'required|string|max:15',
            'plat_nomor' => 'required|string|max:20|unique:customers,plat_nomor',
            'merk_motor' => 'required|string|max:100',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $customer = Customer::create($validated);

        return (new CustomerResource($customer))
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $id)
    {
        $customer = Customer::findOrFail($id);

        return new CustomerResource($customer);
    }

    public function update(Request $request, string $id)
    {
        $customer = Customer::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'no_hp' => 'required|string|max:15',
            'plat_nomor' => 'required|string|max:20|unique:customers,plat_nomor,'.$customer->id,
            'merk_motor' => 'required|string|max:100',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $customer->update($validated);

        return new CustomerResource($customer);
    }

    public function destroy(string $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        return response()->json([
            'message' => 'Data pelanggan berhasil dihapus.',
        ], 200);
    }
}