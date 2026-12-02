<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceOrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'no_invoice' => $this->no_invoice,
            'keluhan' => $this->keluhan,
            'biaya_jasa' => $this->biaya_jasa,
            'total_harga' => $this->total_harga,
            'tanggal_masuk' => $this->tanggal_masuk,
            'tanggal_selesai' => $this->tanggal_selesai,
            'status' => $this->status,
            'pelanggan' => $this->whenLoaded('customer', fn () => [
                'id' => $this->customer->id,
                'nama' => $this->customer->nama,
                'plat_nomor' => $this->customer->plat_nomor,
                'merk_motor' => $this->customer->merk_motor,
            ]),
            'kasir' => $this->whenLoaded('user', fn () => $this->user->name),
            'items' => $this->whenLoaded('serviceItems', fn () => $this->serviceItems->map(fn ($item) => [
                'nama_part' => $item->sparepart?->nama_part,
                'jumlah' => $item->jumlah,
                'subtotal' => $item->subtotal,
            ])),
        ];
    }
}