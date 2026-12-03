<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class ResUser extends Model
{
    // use HasFactory, SoftDeletes;

    protected $table = 'res_users';
    protected $primaryKey = 'id';

    protected $fillable = [
        'password',
    ];
}
