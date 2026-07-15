<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BorrowingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user' => new UserResource($this->whenLoaded('user')),
            'pustakawan' => new UserResource($this->whenLoaded('pustakawan')),
            'jadwal_pengembalian' => $this->jadwal_pengembalian,
            'tanggal_pengembalian' => $this->tanggal_pengembalian,
            'status' => $this->status,
            'denda' => $this->denda,
            'denda_lunas' => $this->denda_lunas,
            'tanggal_pelunasan' => $this->tanggal_pelunasan,
            'items' => BorrowingItemResource::collection($this->whenLoaded('items')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
