<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Application extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'application_categories_id',
        'oauth_clients_id',
        'name',
        'slug',
        'image',
        'auth_url',
        'auth_url_mobile',
        'auth_method',
        'auth_parameter',
        'visibility',
        'status',
        'description',
        'home_url',
		'iframe',
    ];

    protected $dates = ['deleted_at'];

    public function getImageAttribute($value)
    {
        return $value ? asset('storage/images/applications/' . $value) : url('storage/images/dummy.png');
    }

    public function applicationCategory()
    {
        return $this->belongsTo(ApplicationCategory::class, 'application_categories_id', 'id');
    }

    public function t_bookmark()
    {
        return $this->hasMany(T_bookmark::class, 'id_applications', 'id');
    }

    public function oauthClient()
    {
        return $this->belongsTo(OAuthClient::class, 'oauth_clients_id', 'id');
    }

    public function bookmark()
    {
        return $this->hasOne(\App\Models\T_bookmark::class, 'id_applications', 'id');
    }
}
