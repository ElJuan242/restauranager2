<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inventory extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'inventory';

    protected $fillable = [
        'name',
        'description',
        'category',
        'quantity',
        'unit',
        'price',
        'min_stock',
        'active',
        'created_by',
    ];

    protected $casts = [
        'quantity'  => 'decimal:2',
        'price'     => 'decimal:2',
        'min_stock' => 'decimal:2',
        'active'    => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isLowStock(): bool
    {
        return $this->quantity <= $this->min_stock;
    }

    public function getFormattedPriceAttribute(): string
    {
        return '$' . number_format($this->price, 0, ',', '.');
    }

    public static function getCategories(): array
    {
        return [
            'carnes'     => 'Carnes',
            'verduras'   => 'Verduras',
            'granos'     => 'Granos',
            'bebidas'    => 'Bebidas',
            'lácteos'    => 'Lácteos',
            'aceites'    => 'Aceites',
            'condimentos'=> 'Condimentos',
            'insumos'    => 'Insumos',
            'general'    => 'General',
        ];
    }
}
