<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductToken extends Model
{
    protected $fillable = [
        'product_id',
        'token',
        'used',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
