<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_wilayah_strategis extends Model
{
    use HasFactory;

    protected $table = 'm_wilayah_strategis';
    protected $hidden = ['created_at', 'updated_at'];

    protected $guarded = ['id_m_wilayah_startegis'];

}
