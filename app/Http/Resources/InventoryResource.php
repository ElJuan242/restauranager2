<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'description' => $this->description,
            'category'    => $this->category,
            'quantity'    => (float) $this->quantity,
            'unit'        => $this->unit,
            'price'       => (float) $this->price,
            'min_stock'   => (float) $this->min_stock,
            'is_low_stock' => $this->isLowStock(),
            'active'      => (bool) $this->active,
            'created_by'  => $this->whenLoaded('creator', function () {
                return $this->creator->name;
            }),
            'created_at'  => $this->created_at?->toIso8601String(),
            'updated_at'  => $this->updated_at?->toIso8601String(),
        ];
    }
}
