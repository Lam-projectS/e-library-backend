<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul_buku' => $this->judul_buku,
            'isbn' => $this->isbn,
            'penulis' => $this->penulis,
            'penerbit' => $this->penerbit,
            'tahun_terbit' => $this->tahun_terbit,
            'stok_buku' => $this->stok_buku,
            'rak_lokasi' => $this->rak_lokasi,
            'categories' => CategoryResource::collection($this->whenLoaded('categories')),
            'average_rating' => $this->when($this->relationLoaded('reviews'), fn () => $this->averageRating()),
            'reviews_count' => $this->when($this->relationLoaded('reviews'), fn () => $this->reviewsCount()),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
