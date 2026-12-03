<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Panduan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'm_panduan';
    protected $primaryKey = 'id_m_panduan';

    protected $fillable = [
        'nama_panduan',
        'peruntukan_halaman',
        'lokasi_file',
    ];
}
