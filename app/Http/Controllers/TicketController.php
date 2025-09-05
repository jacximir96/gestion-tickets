<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\TicketStatus;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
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
/*     public function index()
    {
        // Verificar si el usuario tiene permiso para ver todos los tickets
        if (auth()->user()->can('ver tickets')) {
            $tickets = Ticket::with(['user', 'category', 'status', 'assignedUser'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        } else {
            // Si no tiene permiso, solo mostrar sus propios tickets
            $tickets = Ticket::with(['user', 'category', 'status', 'assignedUser'])
                ->where('user_id', auth()->id())
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        }

        return view('tickets.index', compact('tickets'));
    } */

    public function index()
    {
        $query = Ticket::with(['user', 'category', 'status', 'assignedUser']);

        // Verificar permisos
        if (auth()->user()->can('ver tickets')) {
            // Puede ver todos los tickets
        } else {
            // Solo sus propios tickets
            $query->where('user_id', auth()->id());
        }

        // Filtrado por búsqueda (ID o título)
        if (request()->has('search') && request('search') != '') {
            $search = request('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('id', $search);
            });
        }

        // Orden y paginación
        $tickets = $query->orderBy('created_at', 'desc')
                        ->paginate(10)
                        ->withQueryString(); // Conserva el search en la paginación

        return view('tickets.index', compact('tickets'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Verificar si el usuario tiene permiso para crear tickets
        if (!auth()->user()->can('crear tickets')) {
            return redirect()->route('tickets.index')
                ->with('error', 'No tienes permiso para crear tickets.');
        }
        
        $categories = TicketCategory::all();
        $users = User::all();

        return view('tickets.create', compact('categories', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Verificar si el usuario tiene permiso para crear tickets
        if (!auth()->user()->can('crear tickets')) {
            return redirect()->route('tickets.index')
                ->with('error', 'No tienes permiso para crear tickets.');
        }
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:ticket_categories,id',
            'assigned_to' => 'nullable|exists:users,id',
            'images.*' => 'nullable|file|mimetypes:image/jpeg,image/png,image/gif,video/mp4,video/avi,video/x-matroska,video/quicktime,video/webm|max:51200'
        ]);

        // Crear el ticket
        $ticket = new Ticket();
        $ticket->title = $request->title;
        $ticket->description = $request->description;
        $ticket->user_id = Auth::id();
        $ticket->category_id = $request->category_id;
        $ticket->status_id = TicketStatus::where('name', 'Abierto')->first()->id;
        $ticket->assigned_to = $request->assigned_to;
        $ticket->save();

        // Procesar imágenes si existen
/*         if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('ticket_images', 'public');
                $ticket->images()->create([
                    'image_path' => $path,
                    'original_name' => $image->getClientOriginalName()
                ]);
            }
        } */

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

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Ticket creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket)
    {
        // Verificar si el usuario tiene permiso para ver este ticket
        if (!auth()->user()->can('ver tickets') && $ticket->user_id !== auth()->id()) {
            return redirect()->route('tickets.index')
                ->with('error', 'No tienes permiso para ver este ticket.');
        }
        
        $ticket->load(['user', 'category', 'status', 'assignedUser', 'comments.user', 'media', 'comments.media']);
        $statuses = TicketStatus::all();
        $users = User::all();

        return view('tickets.show', compact('ticket', 'statuses', 'users'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket)
    {
        // Verificar si el usuario tiene permiso para editar tickets
        if (!auth()->user()->can('editar tickets') && $ticket->user_id !== auth()->id()) {
            return redirect()->route('tickets.index')
                ->with('error', 'No tienes permiso para editar este ticket.');
        }
        
        $categories = TicketCategory::all();
        $statuses = TicketStatus::all();
        $users = User::all();

        return view('tickets.edit', compact('ticket', 'categories', 'statuses', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket)
    {
        // Verificar si el usuario tiene permiso para editar tickets
        if (!auth()->user()->can('editar tickets') && $ticket->user_id !== auth()->id()) {
            return redirect()->route('tickets.index')
                ->with('error', 'No tienes permiso para editar este ticket.');
        }
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:ticket_categories,id',
            'status_id' => 'required|exists:ticket_statuses,id',
            'assigned_to' => 'nullable|exists:users,id',
            /* 'priority' => 'nullable|string|in:Baja,Media,Alta,Urgente', */
        ]);

        // Verificar si el estado ha cambiado a cerrado
        $oldStatus = $ticket->status;
        $newStatus = TicketStatus::find($request->status_id);

        // Verificar si el usuario tiene permiso para cambiar el estado
        if ($oldStatus->id != $newStatus->id && !auth()->user()->can('cambiar estado tickets')) {
            return redirect()->route('tickets.edit', $ticket)
                ->with('error', 'No tienes permiso para cambiar el estado del ticket.');
        }

        // Verificar si el usuario tiene permiso para asignar tickets
        if ($ticket->assigned_to != $request->assigned_to && !auth()->user()->can('asignar tickets')) {
            return redirect()->route('tickets.edit', $ticket)
                ->with('error', 'No tienes permiso para asignar tickets a otros usuarios.');
        }

        $ticket->title = $request->title;
        $ticket->description = $request->description;
        $ticket->category_id = $request->category_id;
        $ticket->status_id = $request->status_id;
        $ticket->assigned_to = $request->assigned_to;
        
        // Actualizar prioridad si se proporciona
/*         if ($request->has('priority')) {
            $ticket->priority = $request->priority;
        } */

        // Si el ticket se está cerrando, registrar la fecha
        if (!$oldStatus->is_closed && $newStatus->is_closed) {
            $ticket->closed_at = now();
        } elseif ($oldStatus->is_closed && !$newStatus->is_closed) {
            // Si se está reabriendo, eliminar la fecha de cierre
            $ticket->closed_at = null;
        }

        $ticket->save();

        // Agregar un comentario sobre el cambio de estado si cambió
        if ($oldStatus->id != $newStatus->id) {
            $ticket->comments()->create([
                'user_id' => Auth::id(),
                'content' => "Estado cambiado de '{$oldStatus->name}' a '{$newStatus->name}'."
            ]);
        }

        // Agregar un comentario sobre la asignación si cambió
        if ($ticket->getOriginal('assigned_to') != $ticket->assigned_to) {
            $assignedUser = $ticket->assigned_to ? User::find($ticket->assigned_to)->name : 'nadie';
            $ticket->comments()->create([
                'user_id' => Auth::id(),
                'content' => "Ticket asignado a {$assignedUser}."
            ]);
        }

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Ticket actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket)
    {
        // Verificar si el usuario tiene permiso para eliminar tickets
        if (!auth()->user()->can('eliminar tickets')) {
            return redirect()->route('tickets.index')
                ->with('error', 'No tienes permiso para eliminar tickets.');
        }
        
        // Eliminar imágenes asociadas
        foreach ($ticket->images as $image) {
            if (file_exists(storage_path('app/public/' . $image->image_path))) {
                unlink(storage_path('app/public/' . $image->image_path));
            }
        }

        // Eliminar comentarios y el ticket
        $ticket->comments()->delete();
        $ticket->images()->delete();
        $ticket->delete();

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket eliminado correctamente.');
    }
}