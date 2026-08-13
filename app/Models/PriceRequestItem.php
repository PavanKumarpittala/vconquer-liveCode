<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PriceRequestItem extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function priceRequest()
    {
        return $this->belongsTo(PriceRequest::class, 'price_request_id', 'id');
    }
}
