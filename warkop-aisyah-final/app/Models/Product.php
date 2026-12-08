<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'category',
        'description',
        'price',
        'cold_price',
        'emoji',
        'image_path',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'price'        => 'integer',
            'cold_price'   => 'integer',
            'is_available' => 'boolean',
            'deleted_at'   => 'datetime',
        ];
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function priceFor(?string $temperature = null): int
    {
        return $temperature === 'cold' ? ($this->cold_price ?? $this->price) : $this->price;
    }
}
