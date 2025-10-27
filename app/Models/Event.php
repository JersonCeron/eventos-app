<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'name',
        'datetime',
        'location',
        'total_tickets',
        'remaining_tickets',
        'ticket_price',
        'image_url',
    ];
}
