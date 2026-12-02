<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SparepartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_part' => $this->kode_part,
            'nama_part' => $this->nama_part,
            'merk' => $this->merk,
            'harga' => $this->harga,
            'stok' => $this->stok,
            'kategori' => $this->whenLoaded('category', fn () => [
                'id' => $this->category->id,
                'nama_kategori' => $this->category->nama_kategori,
            ]),
        ];
    }
}