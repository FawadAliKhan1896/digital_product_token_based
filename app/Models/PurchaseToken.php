<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseToken extends Model
{
    protected $fillable = [
        'token_id',
        'user_id',
        'product_id',
    ];

    public function token(){
        return $this->belongsTo(ProductToken::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function product(){
        return $this->belongsTo(Product::class);
    }
}
