<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketImage extends Model
{
    protected $fillable = [
        'ticket_id',
        'image_path',
        'original_name',
        'mime_type'
    ];

    // Relación con el ticket
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
