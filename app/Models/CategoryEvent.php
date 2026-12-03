<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryEvent extends Model
{
    use HasFactory;

    protected $table = 'category_events';

    protected $fillable = [
        'id_category_event',
        'uuid_category_event',
        'nama_category_event',
    ];

    public $timestamps = true;

    // Relasi pseudo untuk mendapatkan event
    public function events()
    {

        // dd(Event::whereJsonContains('id_kategori_event', $this->id_category_event)->get(), $this->id_category_event);
        return Event::whereJsonContains('id_kategori_event', $this->id_category_event)->get();
    }
}

