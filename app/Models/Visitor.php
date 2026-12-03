<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    use HasFactory;

    protected $fillable = [
        'ip_address',
        'visited_at',
        'url',
        'created_at',
        'updated_at',
        'browser',
        'os',
        'device'
    ];
}
