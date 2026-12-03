<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventIkp extends Model
{
    use HasFactory;

    protected $table = 'event_ikp';

    protected $fillable = [
        'organizer',
        'address',
        'latitude',
        'longitude',
        'start_date',
        'end_date',
        'name_indonesia',
        'name_inggris',
        'description_indonesia',
        'description_inggris',
        'event_thumbnail',
        'id_kategori_event',
        'link_detail_event',
        'color',
    ];

    public $timestamps = true;
}
