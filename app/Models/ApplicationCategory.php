<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ApplicationCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'icon',
        'bg_color',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $dates = [
        'deleted_at',
    ];

    public function applications()
    {
        return $this->hasMany(Application::class, 'application_categories_id', 'id')->where('status', 'Active');
    }

    public function getIconAttribute($value)
    {
        return asset('storage/icon/' . $value);
    }
}
