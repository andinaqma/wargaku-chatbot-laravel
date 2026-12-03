<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_kecamatan extends Model
{
    use HasFactory;

    protected $table = 'm_kecamatan';
    protected $hidden = ['created_at', 'updated_at'];

    public $timestamps = false;

    public function M_kota_kabupaten()
    {
        return $this->belongsTo(M_kota_kabupaten::class, 'm_kota_kabupaten_id');
    }

    public function M_kelurahan()
    {
        return $this->hasMany(M_kelurahan::class, 'm_kecamatan_id', 'm_kecamatan_id');
    }
}
