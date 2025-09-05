@extends('layouts.app')

@section('styles')
<style>
    /* Estilos para las menciones */
    .mentions-suggestions {
        position: absolute;
        z-index: 1000;
    }
    
    .mention-suggestion {
        cursor: pointer;
        transition: background-color 0.2s;
    }
    
    .mention-suggestion:hover {
        background-color: #f8f9fa;
    }
    
    /* Estilos para los botones de acción */
    .action-buttons .btn {
        margin-right: 5px;
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
    
    /* Estilos para la previsualización de archivos */
    .preview-item {
        display: inline-block;
        vertical-align: top;
    }
    
    .badge {
        color: white;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>{{ __('Ticket #') . $ticket->id }}</span>
                    <div class="action-buttons">
                        <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> {{ __('Editar') }}
                        </a>
                        <a href="{{ route('tickets.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> {{ __('Volver') }}
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-8">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">{{ $ticket->title }}</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <span class="badge bg-primary">{{ $ticket->status->name }}</span>
                                        <span class="badge bg-info">{{ $ticket->category->name }}</span>
                                        <span class="badge bg-secondary">{{ $ticket->priority }}</span>
                                    </div>
                                    
                                    <div class="ticket-description mb-4">
                                        {!! nl2br(e($ticket->description)) !!}
                                    </div>
                                    
                                    @if($ticket->media->count() > 0)
<!--                                         <div class="ticket-media mb-4">
                                            <h6 class="border-bottom pb-2 mb-3">Archivos adjuntos</h6>
                                            <div class="row">
                                                @foreach($ticket->media as $media)
                                                    <div class="col-md-3 mb-3">
                                                        <div class="card">
                                                            <a href="{{ route('ticket.media.show', $media) }}" target="_blank">
                                                                <img src="{{ route('ticket.media.show', $media) }}" class="card-img-top" alt="{{ $media->file_name }}">
                                                            </a>
                                                            <div class="card-body p-2">
                                                                <p class="card-text small text-truncate">{{ $media->file_name }}</p>
                                                                @if(Auth::id() == $ticket->user_id)
                                                                    <form action="{{ route('ticket.media.destroy', $media) }}" method="POST">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este archivo?')">
                                                                            <i class="fas fa-trash"></i>
                                                                        </button>
                                                                    </form>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div> -->
<div class="ticket-media mb-4">
    <h6 class="border-bottom pb-2 mb-3">Archivos adjuntos</h6>
    <div class="row">
        @foreach($ticket->media as $media)
            <div class="col-md-3 mb-3">
                <div class="card">
                    <a href="{{ route('ticket.media.show', $media) }}" target="_blank">
                        @if(Str::startsWith($media->mime_type, 'image/'))
                            <img src="{{ route('ticket.media.show', $media) }}"
                                 class="card-img-top img-thumbnail"
                                 alt="{{ $media->original_name }}"
                                 style="width: 100%; height: 120px; object-fit: cover;">
                        @elseif(Str::startsWith($media->mime_type, 'video/'))
                            <div class="position-relative">
                                <img src="{{ asset('images/video-placeholder.png') }}"
                                     class="card-img-top img-thumbnail"
                                     alt="Video"
                                     style="width: 100%; height: 120px; object-fit: cover;">
                                <i class="fas fa-play-circle text-white position-absolute top-50 start-50 translate-middle"
                                   style="font-size: 3rem; opacity: 0.7;"></i>
                            </div>
                        @else
                            <img src="{{ asset('images/file-placeholder.png') }}"
                                 class="card-img-top img-thumbnail"
                                 alt="Archivo"
                                 style="width: 100%; height: 120px; object-fit: cover;">
                        @endif
                    </a>

                    <div class="card-body p-2">
                        <p class="card-text small text-truncate">{{ $media->original_name }}</p>

                        @if(Auth::id() == $ticket->user_id)
                            <form action="{{ route('ticket.media.destroy', $media) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este archivo?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>



                                    @endif
                                </div>
                            </div>
                            
                            <!-- Comentarios -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Comentarios</h5>
                                </div>
                                <div class="card-body">
                                    @forelse($ticket->comments as $comment)
                                        <div class="comment-box mb-3 pb-3 border-bottom">
                                            <div class="comment-header">
                                                <div>
                                                    <span class="comment-user">{{ $comment->user->name }}</span>
                                                    <span class="comment-date">{{ $comment->created_at->format('d/m/Y H:i') }}</span>
                                                </div>
                                                @if(Auth::id() == $comment->user_id)
                                                    <form action="{{ route('ticket.comments.destroy', $comment) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este comentario?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                            <div class="mt-2">
                                                {!! nl2br(e($comment->content)) !!}
                                            </div>
                                            
                                            <!-- Archivos multimedia del comentario -->
<!--                                             @if($comment->media->count() > 0)
                                                <div class="mt-3">
                                                    <div class="row">
                                                        @foreach($comment->media as $media)
                                                            <div class="col-md-3 mb-3">
                                                                <div class="card">
                                                                    @if($media->file_type == 'image')
                                                                        <a href="{{ route('comment.media.show', $media) }}" target="_blank">
                                                                            <img src="{{ route('comment.media.show', $media) }}" class="card-img-top" alt="{{ $media->file_name }}">
                                                                        </a>
                                                                    @elseif($media->file_type == 'video')
                                                                        <div class="ratio ratio-16x9">
                                                                            <video controls>
                                                                                <source src="{{ route('comment.media.show', $media) }}" type="{{ $media->mime_type }}">
                                                                                Tu navegador no soporta el elemento de video.
                                                                            </video>
                                                                        </div>
                                                                    @endif
                                                                    <div class="card-body p-2">
                                                                        <p class="card-text small text-truncate">{{ $media->file_name }}</p>
                                                                        @if(Auth::id() == $comment->user_id)
                                                                            <form action="{{ route('comment.media.destroy', $media) }}" method="POST">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este archivo?')">
                                                                                    <i class="fas fa-trash"></i>
                                                                                </button>
                                                                            </form>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif -->
@if($comment->media->count() > 0)
    <div class="mt-3">
        <h6 class="border-bottom pb-2 mb-3">Archivos del comentario</h6>
        <div class="row">
            @foreach($comment->media as $media)
                <div class="col-md-3 mb-3">
                    <div class="card">
                        <a href="{{ route('comment.media.show', $media) }}" target="_blank">
                            @if(Str::startsWith($media->mime_type, 'image/'))
                                <img src="{{ route('comment.media.show', $media) }}"
                                     class="card-img-top img-thumbnail"
                                     alt="{{ $media->original_name }}"
                                     style="width: 100%; height: 120px; object-fit: cover;">
                            @elseif(Str::startsWith($media->mime_type, 'video/'))
                                <div class="position-relative">
                                    <img src="{{ asset('images/video-placeholder.png') }}"
                                         class="card-img-top img-thumbnail"
                                         alt="Video"
                                         style="width: 100%; height: 120px; object-fit: cover;">
                                    <i class="fas fa-play-circle text-white position-absolute top-50 start-50 translate-middle"
                                       style="font-size: 3rem; opacity: 0.7;"></i>
                                </div>
                            @else
                                <img src="{{ asset('images/file-placeholder.png') }}"
                                     class="card-img-top img-thumbnail"
                                     alt="Archivo"
                                     style="width: 100%; height: 120px; object-fit: cover;">
                            @endif
                        </a>

                        <div class="card-body p-2">
                            <p class="card-text small text-truncate">{{ $media->original_name }}</p>

                            @if(Auth::id() == $comment->user_id)
                                <form action="{{ route('comment.media.destroy', $media) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este archivo?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif




                                        </div>
                                    @empty
                                        <p class="text-muted">No hay comentarios aún.</p>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Formulario para agregar comentarios -->
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Agregar comentario</h5>
                                </div>
                                <div class="card-body">
                                    <!-- Elemento oculto con datos de usuarios para menciones -->
                                    <div id="users-data" data-users="{{ json_encode($users) }}" style="display: none;"></div>
                                    
                                    <form action="{{ route('ticket.comments.store', $ticket) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-group mb-3 position-relative">
                                            <textarea class="form-control" id="content" name="content" rows="3" required placeholder="Escribe tu comentario aquí... Usa @nombre para mencionar a otros usuarios"></textarea>
                                            <small class="form-text text-muted">Escribe @ seguido del nombre para mencionar a un usuario</small>
                                        </div>
                                        
                                        <div class="form-group mb-3">
                                            <label for="media" class="form-label">
                                                <i class="fas fa-paperclip me-1"></i> Adjuntar archivos (opcional)
                                            </label>
                                            <input type="file" class="form-control" id="media" name="media[]" multiple accept="image/*,video/*" onchange="validateFiles(this)">
                                            <small class="form-text text-muted">Puede seleccionar hasta 5 archivos. Formatos permitidos: imágenes y videos. Tamaño máximo: 10MB por archivo.</small>

                                            <script>
                                                function validateFiles(input) {
                                                    const maxSize = 50 * 1024 * 1024; // 10MB en bytes

                                                    for (let file of input.files) {
                                                        if (file.size > maxSize) {
                                                            alert(`El archivo "${file.name}" supera los 50MB.`);
                                                            input.value = ""; // Limpiar el input
                                                            return;
                                                        }
                                                    }
                                                }
                                            </script>
                                        </div>
                                        
                                        <div id="preview-container" class="preview-container mb-3"></div>
                                        
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-comment"></i> Comentar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Información</h5>
                                </div>
                                <div class="card-body">
                                    <p><strong>Creado por:</strong> {{ $ticket->user->name }}</p>
                                    <p><strong>Asignado a:</strong> {{ $ticket->assignedUser ? $ticket->assignedUser->name : 'Sin asignar' }}</p>
                                    <p><strong>Fecha de creación:</strong> {{ $ticket->created_at->format('d/m/Y H:i') }}</p>
                                    @if($ticket->closed_at)
                                        <p><strong>Fecha de cierre:</strong> {{ $ticket->closed_at->format('d/m/Y H:i') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Cambiar estado</h5>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('tickets.update', $ticket) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="title" value="{{ $ticket->title }}">
                                        <input type="hidden" name="description" value="{{ $ticket->description }}">
                                        <input type="hidden" name="category_id" value="{{ $ticket->category_id }}">
                                        <!-- <input type="hidden" name="priority" value="{{ $ticket->priority }}"> -->
                                        <input type="hidden" name="assigned_to" value="{{ $ticket->assigned_to }}">
                                        
                                        <div class="form-group mb-3">
                                            <label for="status_id">Estado</label>
                                            <select class="form-control" id="status_id" name="status_id" required>
                                                @foreach ($statuses as $status)
                                                    <option value="{{ $status->id }}" {{ $ticket->status_id == $status->id ? 'selected' : '' }}>
                                                        {{ $status->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Actualizar estado
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Acciones</h5>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('tickets.destroy', $ticket) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('¿Estás seguro de eliminar este ticket? Esta acción no se puede deshacer.')">
                                            <i class="fas fa-trash"></i> Eliminar ticket
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/mentions.js') }}"></script>
<script src="{{ asset('js/file-upload.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Desactivar confirmaciones del navegador para formularios
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.setAttribute('onsubmit', 'return true;');
        });
    });
</script>
@endsection