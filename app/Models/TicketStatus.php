<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketStatus extends Model
{
    protected $fillable = [
        'name',
        'color',
        'is_closed'
    ];

    protected $casts = [
        'is_closed' => 'boolean',
    ];

    // Relación con los tickets
    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'status_id');
    }
}
