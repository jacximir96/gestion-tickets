<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommentMedia extends Model
{
    protected $fillable = [
        'comment_id',
        'file_path',
        'file_name',
        'file_type',
        'mime_type',
    ];
    
    public function comment()
    {
        return $this->belongsTo(TicketComment::class, 'comment_id');
    }
}
