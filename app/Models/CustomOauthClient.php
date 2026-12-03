<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Passport\Client;

class CustomOauthClient extends Client
{
    // use SoftDeletes;

    protected $fillable = [
        'name',
        'secret',
        'provider',
        'redirect',
        'personal_access_client',
        'password_client',
        'revoked',
    ];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    protected $dates = ['deleted_at'];
}
