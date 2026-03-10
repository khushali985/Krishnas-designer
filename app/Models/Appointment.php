<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'user_id',
        'custom_order_id',
        'appointment_type',
        'appointment_date',
        'appointment_time',
        'notes',
        'status'
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'appointment_time' => 'datetime:H:i',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customOrder()
    {
        return $this->belongsTo(CustomOrder::class);
    }
}