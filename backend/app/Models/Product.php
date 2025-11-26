<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'barcode',
        'price',
        'stock',
        'category',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function recommendations()
    {
        return $this->hasMany(Recommendation::class);
    }

    public function recommendedBy()
    {
        return $this->hasMany(Recommendation::class, 'recommended_product_id');
    }
}