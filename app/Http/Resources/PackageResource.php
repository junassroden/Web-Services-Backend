<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Package */
class PackageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'category' => $this->category,
            'price' => $this->price,
            'price_prefix' => $this->price_prefix,
            'price_suffix' => $this->price_suffix,
            'description' => $this->description,
            'features' => $this->features ?? [],
            'is_popular' => $this->is_popular,
            'sort_order' => $this->sort_order,
            // Admin-only field; hidden on the public endpoint.
            'is_active' => $this->when($request->user() !== null, $this->is_active),
        ];
    }
}
