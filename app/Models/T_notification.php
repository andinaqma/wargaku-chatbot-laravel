<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class T_notification extends Model
{
    use HasFactory;

    protected $table = 't_notification';
    protected $fillable = ['nik', 'title', 'body', 'redirect'];

    protected $guarded = ['id'];

}
