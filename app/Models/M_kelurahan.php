<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_kelurahan extends Model
{
    use HasFactory;

    protected $table = 'm_kelurahan';
    protected $hidden = ['created_at', 'updated_at'];

    public $timestamps = false;

    public function M_kecamatan()
    {
        return $this->belongsTo(M_kecamatan::class, 'm_kecamatan_id');
    }

    public function M_kota_kabupaten()
    {
        return $this->belongsTo(M_kota_kabupaten::class, 'm_kota_kabupaten_id');
    }

    public function M_provinsi()
    {
        return $this->belongsTo(M_provinsi::class, 'm_provinsi_id');
    }
}
