<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomOrder extends Model
{
    protected $fillable = [
        'user_id',
        'design_id',
        'fabric_id',
        'color_id',
        'occasion_id',
        'budget',
        'inspiration_image',
        'notes',
        'status'
    ];

    protected $casts = [
        'budget' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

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

    public function appointment()
    {
        return $this->hasOne(Appointment::class);
    }
}