<?php

namespace App\Http\Controllers;

use App\Models\CommentMedia;
use App\Models\TicketComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class CommentMediaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Almacena un nuevo archivo multimedia para un comentario
     */
    public function store(Request $request, TicketComment $comment)
    {
        $request->validate([
            'media' => 'required|file|max:51200', // 10MB max
        ]);
        
        $file = $request->file('media');
        $mimeType = $file->getMimeType();
        $fileType = explode('/', $mimeType)[0]; // 'image' o 'video'
        
        if (!in_array($fileType, ['image', 'video'])) {
            return redirect()->back()->with('error', 'Solo se permiten archivos de imagen o video.');
        }
        
        $fileName = time() . '_' . $file->getClientOriginalName();
        
        // Almacenar el archivo
        $path = $file->storeAs('comment_media', $fileName, 'public');
        
        // Procesamiento de imagen simplificado sin usar Intervention\Image
        // Simplemente almacenamos el archivo tal como está
        
        // Crear el registro en la base de datos
        CommentMedia::create([
            'comment_id' => $comment->id,
            'file_path' => $path,
            'file_name' => $fileName,
            'file_type' => $fileType,
            'mime_type' => $mimeType,
        ]);
        
        return redirect()->back()->with('success', 'Archivo subido correctamente.');
    }
    
    /**
     * Muestra un archivo multimedia
     */
    public function show(CommentMedia $media)
    {
        return response()->file(storage_path('app/public/' . $media->file_path));
    }
    
    /**
     * Elimina un archivo multimedia
     */
    public function destroy(CommentMedia $media)
    {
        // Verificar que el usuario actual es el propietario del comentario o un administrador
        $comment = $media->comment;
        if (auth()->id() !== $comment->user_id && !auth()->user()->is_admin) {
            return redirect()->back()->with('error', 'No tienes permiso para eliminar este archivo.');
        }
        
        // Eliminar el archivo del almacenamiento
        Storage::disk('public')->delete($media->file_path);
        
        // Eliminar el registro de la base de datos
        $media->delete();
        
        return redirect()->back()->with('success', 'Archivo eliminado correctamente.');
    }
}
