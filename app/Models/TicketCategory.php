<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketCategory extends Model
{
    protected $fillable = [
        'name',
        'description',
        'color'
    ];

    // Relación con los tickets
    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'category_id');
    }
}
