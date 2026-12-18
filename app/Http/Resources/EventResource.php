<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'kategori' => $this->whenLoaded('kategoriEvent', function () {
                return [
                    'id' => $this->kategoriEvent->id,
                    'nama_kategori' => $this->kategoriEvent->nama_kategori,
                ];
            }),
            'deskripsi' => $this->deskripsi,
            'tanggal_event' => $this->tanggal_event,
            'lokasi' => $this->lokasi,
            'kuota' => $this->kuota,
            'harga' => $this->harga,
            'status' => $this->status,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}