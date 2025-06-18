<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Merchant extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'merchant';
    protected $primaryKey = "id";
    protected $fillable = [
        'user_id',
        'code',
        'name',
        'type',
        'business_type',
        'business_sector',
        'province',
        'city',
        'balance',
        'banner',
        'profile_picture'
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
