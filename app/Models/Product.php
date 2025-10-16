<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'price', 'description', 'brand_id'];

    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    public function brand() {
        return $this->belongsTo(Brand::class);
    }
}
