<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'title',
        'description',
        'user_id',
        'category_id',
        'status_id',
        'assigned_to',
        'closed_at'
    ];

    protected $casts = [
        'closed_at' => 'datetime',
    ];

    // Relación con el usuario que creó el ticket
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con el usuario asignado al ticket
    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    // Relación con la categoría del ticket
    public function category()
    {
        return $this->belongsTo(TicketCategory::class, 'category_id');
    }

    // Relación con el estado del ticket
    public function status()
    {
        return $this->belongsTo(TicketStatus::class, 'status_id');
    }

    // Relación con los comentarios del ticket
    public function comments()
    {
        return $this->hasMany(TicketComment::class);
    }

    // Relación con las imágenes del ticket
    public function images()
    {
        return $this->hasMany(TicketImage::class);
    }
    
    // Relación con los archivos multimedia del ticket
    public function media()
    {
        return $this->hasMany(TicketImage::class);
    }
}
