<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fabric extends Model
{
    public $timestamps = false;

    protected $fillable = ['name'];

    public function designAttributes()
    {
        return $this->hasMany(DesignAttribute::class);
    }
}