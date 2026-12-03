<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class T_fcm extends Model
{
    use HasFactory;

    protected $table = 't_fcm';
    protected $fillable = ['nik', 'fcm_token', 'body', 'device_name'];

    protected $guarded = ['id'];

}
