<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Occasion extends Model
{
    public $timestamps = false;

    protected $fillable = ['name'];

    public function designAttributes()
    {
        return $this->hasMany(DesignAttribute::class);
    }
}