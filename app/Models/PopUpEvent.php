<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PopUpEvent extends Model
{
    use HasFactory;

    protected $table = 'pop_up_event';

    protected $fillable = [
        'title',
        'description',
        'image',
        'link',
        'is_active',
    ];
}
