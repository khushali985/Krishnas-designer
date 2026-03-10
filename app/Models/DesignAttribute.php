<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DesignAttribute extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'design_id',
        'fabric_id',
        'color_id',
        'occasion_id'
    ];

    public function design()
    {
        return $this->belongsTo(Design::class);
    }

    public function fabric()
    {
        return $this->belongsTo(Fabric::class);
    }

    public function color()
    {
        return $this->belongsTo(Color::class);
    }

    public function occasion()
    {
        return $this->belongsTo(Occasion::class);
    }
}