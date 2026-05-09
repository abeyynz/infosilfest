<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'ticket_id',
        'quantity',
        'price'
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
