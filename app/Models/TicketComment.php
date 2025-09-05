<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketComment extends Model
{
    protected $fillable = [
        'ticket_id',
        'user_id',
        'content'
    ];

    // Relación con el ticket
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    // Relación con el usuario que hizo el comentario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // Relación con los medios del comentario
    public function media()
    {
        return $this->hasMany(CommentMedia::class, 'comment_id');
    }
}
