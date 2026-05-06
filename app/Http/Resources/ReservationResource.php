<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'client_name'      => $this->client_name,
            'client_phone'     => $this->client_phone,
            'client_email'     => $this->client_email,
            'reservation_date' => $this->reservation_date?->toIso8601String(),
            'people_count'     => (int) $this->people_count,
            'table_number'     => $this->table_number,
            'status'           => $this->status,
            'status_label'     => $this->status_label,
            'status_color'     => $this->status_color,
            'notes'            => $this->notes,
            'created_by'       => $this->whenLoaded('creator', function () {
                return $this->creator->name;
            }),
            'created_at'       => $this->created_at?->toIso8601String(),
            'updated_at'       => $this->updated_at?->toIso8601String(),
        ];
    }
}
