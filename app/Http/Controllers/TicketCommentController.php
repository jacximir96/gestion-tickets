<?php

namespace App\Http\Controllers;

use App\Models\CommentMedia;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Notification;
use App\Notifications\UserMentioned;

class TicketCommentController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Store a newly created comment in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Ticket  $ticket
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Ticket $ticket)
    {
        // Verificar si el usuario tiene permiso para crear comentarios
        if (!auth()->user()->can('crear comentarios')) {
            return redirect()->route('tickets.show', $ticket)
                ->with('error', 'No tienes permiso para agregar comentarios.');
        }
        
        $request->validate([
            'content' => 'required|string',
            'media.*' => 'nullable|file|max:51200', // 10MB max por archivo
        ]);

        $comment = new TicketComment();
        $comment->ticket_id = $ticket->id;
        $comment->user_id = Auth::id();
        $comment->content = $request->content;
        $comment->save();
        
        // Procesar menciones de usuarios (@usuario)
        if (auth()->user()->can('mencionar usuarios')) {
            $this->processMentions($comment);
        }
        
        // Procesar archivos multimedia si se han subido
        if ($request->hasFile('media')) {
            foreach ($request->file('media') as $file) {
                $mimeType = $file->getMimeType();
                $fileType = explode('/', $mimeType)[0]; // 'image' o 'video'
                
                if (!in_array($fileType, ['image', 'video'])) {
                    continue; // Saltar archivos que no sean imágenes o videos
                }
                
                $fileName = time() . '_' . $file->getClientOriginalName();
                
                // Almacenar el archivo
                $path = $file->storeAs('comment_media', $fileName, 'public');
                
                // Crear el registro en la base de datos
                CommentMedia::create([
                    'comment_id' => $comment->id,
                    'file_path' => $path,
                    'file_name' => $fileName,
                    'file_type' => $fileType,
                    'mime_type' => $mimeType,
                ]);
            }
        }

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Comentario agregado correctamente.');
    }

    /**
     * Remove the specified comment from storage.
     *
     * @param  \App\Models\TicketComment  $comment
     * @return \Illuminate\Http\Response
     */
    public function destroy(TicketComment $comment)
    {
        $ticket = $comment->ticket;
        
        // Verificar si el usuario tiene permiso para eliminar comentarios
        if (Auth::id() == $comment->user_id || auth()->user()->can('eliminar comentarios')) {
            // Eliminar los archivos multimedia asociados
            foreach ($comment->media as $media) {
                Storage::disk('public')->delete($media->file_path);
                $media->delete();
            }
            
            $comment->delete();
            return redirect()->route('tickets.show', $ticket)
                ->with('success', 'Comentario eliminado correctamente.');
        }
        
        return redirect()->route('tickets.show', $ticket)
            ->with('error', 'No tienes permiso para eliminar este comentario.');
    }
    
    /**
     * Procesar menciones de usuarios en el comentario.
     *
     * @param  \App\Models\TicketComment  $comment
     * @return void
     */
    private function processMentions(TicketComment $comment)
    {
        // Buscar menciones en el formato @usuario
        preg_match_all('/@([a-zA-Z0-9_]+)/', $comment->content, $matches);
        
        if (!empty($matches[1])) {
            $mentionedUsernames = $matches[1];
            
            // Buscar usuarios por nombre
            $mentionedUsers = User::whereIn('name', $mentionedUsernames)->get();
            
            // Notificar a los usuarios mencionados
            foreach ($mentionedUsers as $user) {
                // No notificar al autor del comentario
                if ($user->id != $comment->user_id) {
                    // Aquí se implementaría la notificación
                    // Por ahora, solo actualizamos el contenido con enlaces
                    $comment->content = str_replace(
                        '@' . $user->name,
                        '<a href="' . route('users.show', $user) . '">@' . $user->name . '</a>',
                        $comment->content
                    );
                }
            }
            
            // Guardar el comentario con los enlaces
            $comment->save();
        }
    }
}