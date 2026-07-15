<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user' => new UserResource($this->whenLoaded('user')),
            'book' => new BookResource($this->whenLoaded('book')),
            'rating' => $this->rating,
            'ulasan' => $this->ulasan,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
