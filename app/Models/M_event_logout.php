<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class M_event_logout extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'm_event_logout';
    protected $hidden = ['created_at', 'updated_at'];

    public $timestamps = false;
}
