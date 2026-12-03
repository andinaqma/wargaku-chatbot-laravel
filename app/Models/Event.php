<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';

    protected $fillable = [
        'id',
        'id_event',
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
        'id_kategori_event', // Kolom JSON
        'link_detail_event',
        'color',
        'opd',
    ];

    public $timestamps = true;

    // Relasi pseudo untuk mendapatkan kategori
    public function category()
    {
        return $this->belongsTo(CategoryEvent::class, 'id_kategori_event', 'id_category_event');
    }

    public function parsedCategories()
    {
        return json_decode($this->id_kategori_event, true) ?? [];
    }
}
