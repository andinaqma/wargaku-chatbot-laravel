<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class T_bookmark extends Model
{
    use HasFactory;

    protected $table = 't_bookmark';
    protected $fillable = ['id_user', 'id_applications', 'favorite', 'order'];

    protected $guarded = ['id'];

    public function application()
    {
        return $this->belongsTo(Application::class, 'id_applications', 'id');
    }
}
