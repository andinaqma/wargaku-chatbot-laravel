<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_provinsi extends Model
{
    use HasFactory;

    protected $table = 'm_provinsi';
    protected $hidden = ['created_at', 'updated_at'];

    public $timestamps = false;

    public function M_kota_kabupaten()
    {
        return $this->hasMany(M_kota_kabupaten::class, 'm_provinsi_id', 'm_provinsi_id');
    }
}
