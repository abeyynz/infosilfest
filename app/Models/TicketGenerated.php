<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketGenerated extends Model
{
    protected $table = 'tickets_generated';
    protected $fillable = ['order_id', 'qr_code', 'status'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
