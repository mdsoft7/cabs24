<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'route_name',
        'category'
    ];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
