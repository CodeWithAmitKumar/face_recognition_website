<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Studio extends Authenticatable
{
    use Notifiable;

    protected $table = 'studios';
    protected $primaryKey = 'studio_id';

    protected $fillable = [
        'owner_name',
        'studio_name',
        'email',
        'password',
        'address_at',
        'address_po',
        'district',
        'state',
        'pin_code',
        'whatsapp_no',
        'contact_no',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}

