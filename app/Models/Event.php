<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
   use HasFactory;
    protected $fillable = [
        'event_name',
        'start_date',
        'end_date',
        'is_recurring',
        'recurring_type',
        'recurring_weekdays',
    ];

    protected $casts = [
        'start_date' => 'date:Y-m-d',
        'end_date' => 'date:Y-m-d',
        'created_at'=>'date:Y-m-d',
        'is_recurring' => 'boolean',
        'recurring_weekdays' => 'array',
    ];


}
