<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Product extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'product';
    protected $primaryKey = "id";
    protected $fillable = [
        'merchant_id',
        'code',
        'name',
        'description',
        'price',
        'stock',
        'unit',
        'image'
    ];

    public function merchant()
    {
        return $this->belongsTo(Merchant::class, 'merchant_id');
    }

    // public function order_carts()
    // {
    //     return $this->hasMany(OrderCart::class, 'order_id');
    // }
}
