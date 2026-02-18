<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'gst_number',
        'name',
        'email',
        'phone',
        'city',
        'state',
        'pincode',
        'gst_status',
        'address',
        'contact_person_name',
        'contact_email',
        'contact_number',
        'constitution_of_business',
        'taxpayer_type',
        'legal_name'
    ];
}
