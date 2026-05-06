<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reservation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'client_name',
        'client_phone',
        'client_email',
        'reservation_date',
        'people_count',
        'table_number',
        'status',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'reservation_date' => 'datetime',
        'people_count'     => 'integer',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'Pendiente',
            'confirmed' => 'Confirmada',
            'cancelled' => 'Cancelada',
            'completed' => 'Completada',
            default     => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'warning',
            'confirmed' => 'success',
            'cancelled' => 'danger',
            'completed' => 'secondary',
            default     => 'secondary',
        };
    }

    public static function getStatuses(): array
    {
        return [
            'pending'   => 'Pendiente',
            'confirmed' => 'Confirmada',
            'cancelled' => 'Cancelada',
            'completed' => 'Completada',
        ];
    }

    public function scopeUpcoming($query)
    {
        return $query->where('reservation_date', '>=', now())
                     ->where('status', '!=', 'cancelled')
                     ->orderBy('reservation_date');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('reservation_date', today());
    }
}
