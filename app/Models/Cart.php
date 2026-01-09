<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'product_name',
        'price',
        'image',
        'qty' // fixed from 'quantity' based on migration if applicable, previously was 'qty' in controller
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
