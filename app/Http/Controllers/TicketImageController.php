<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TicketImageController extends Controller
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
     * Display a listing of the resource.
     */
    public function index()
    {
        // No implementado
        return redirect()->route('tickets.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // No implementado
        return redirect()->route('tickets.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Ticket $ticket)
    {
        $request->validate([
            'images.*' => 'nullable|file|mimetypes:image/jpeg,image/png,image/gif,video/mp4,video/avi,video/x-matroska,video/quicktime,video/webm|max:51200'
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('ticket_images', 'public');
                $ticket->images()->create([
                    'image_path' => $path,
                    'original_name' => $image->getClientOriginalName(),
                    'mime_type' => $image->getClientMimeType()
                ]);
            }
        }

        // Redireccionar según el parámetro redirect_to
        if ($request->has('redirect_to') && $request->redirect_to === 'edit') {
            return redirect()->route('tickets.edit', $ticket)
                ->with('success', 'Archivos agregados correctamente.');
        }

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Archivos agregados correctamente.');
    }

    /**
     * Display the specified resource.
     */
/*     public function show($media)
    {
        // Buscar la imagen por ID
        $image = TicketImage::findOrFail($media);
        
        // Verificar que el archivo existe
        $filePath = storage_path('app/public/' . $image->image_path);
        if (!file_exists($filePath)) {
            abort(404, 'Archivo no encontrado');
        }
        
        return response()->file($filePath);
    } */
public function show($media)
{
    $image = TicketImage::findOrFail($media);

    $filePath = storage_path('app/public/' . $image->image_path);
    if (!file_exists($filePath)) {
        abort(404, 'Archivo no encontrado');
    }

    return response()->file($filePath, [
        'Content-Type' => $image->mime_type,
        'Content-Disposition' => 'inline; filename="' . $image->original_name . '"'
    ]);
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // No implementado
        return redirect()->route('tickets.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // No implementado
        return redirect()->route('tickets.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $media)
    {
        // Buscar la imagen por ID
        $image = TicketImage::findOrFail($media);
        $ticket = $image->ticket;
        
        // Eliminar el archivo físico
        if (Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }
        
        // Eliminar el registro de la base de datos
        $image->delete();
        
        // Redireccionar según el parámetro redirect_to
        if ($request->has('redirect_to') && $request->redirect_to === 'edit') {
            return redirect()->route('tickets.edit', $ticket)
                ->with('success', 'Imagen eliminada correctamente.');
        }
        
        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Imagen eliminada correctamente.');
    }
}
