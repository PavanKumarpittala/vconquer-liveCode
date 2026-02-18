<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class SapCustomer extends Authenticatable
{
    use Notifiable;

    protected $table = 'sap_customers';

    protected $guarded = ['id'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Tell Laravel to use `e_mail` instead of `email`
     */
    public function getAuthIdentifierName()
    {
        return 'e_mail';
    }

    // Existing relations (keep them)
    public function addresses()
    {
        return $this->hasMany(SapCustomerAddress::class);
    }

    public function contacts()
    {
        return $this->hasMany(SapCustomerContact::class);
    }
}
