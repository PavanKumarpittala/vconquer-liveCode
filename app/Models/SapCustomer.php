<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SapCustomer extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    function addresses() {
        return $this->hasMany(SapCustomerAddress::class);
    }

    function contacts() {
        return $this->hasMany(SapCustomerContact::class);
    }
}
