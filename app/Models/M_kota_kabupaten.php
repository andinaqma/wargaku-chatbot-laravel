<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_kota_kabupaten extends Model
{
    use HasFactory;

    protected $table = 'm_kota_kabupaten';
    protected $hidden = ['created_at', 'updated_at'];

    public $timestamps = false;

    public function M_provinsi()
    {
        return $this->belongsTo(M_provinsi::class, 'm_provinsi_id');
    }

    public function M_kecamatan()
    {
        return $this->hasMany(M_kecamatan::class, 'm_kota_kabupaten_id', 'm_kota_kabupaten_id');
    }
}
