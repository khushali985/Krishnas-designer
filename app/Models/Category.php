<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image'
    ];

    public function collections()
    {
        return $this->hasMany(Collection::class);
    }

    public function designs()
    {
        return $this->hasMany(Design::class);
    }
}