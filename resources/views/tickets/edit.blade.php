@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>{{ __('Editar Ticket #') . $ticket->id }}</span>
                    <div>
                        <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i> {{ __('Ver') }}
                        </a>
                        <a href="{{ route('tickets.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> {{ __('Volver') }}
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Formulario de actualización de ticket -->
                    <form action="{{ route('tickets.update', $ticket) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label for="title">Título</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $ticket->title) }}" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="category_id">Categoría</label>
                            <select class="form-control" id="category_id" name="category_id" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $ticket->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="status_id">Estado</label>
                            <select class="form-control" id="status_id" name="status_id" required>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->id }}" {{ old('status_id', $ticket->status_id) == $status->id ? 'selected' : '' }}>
                                        {{ $status->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="assigned_to">Asignar a</label>
                            <select class="form-control" id="assigned_to" name="assigned_to">
                                <option value="">Sin asignar</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" {{ old('assigned_to', $ticket->assigned_to) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="description">Descripción</label>
                            <textarea class="form-control" id="description" name="description" rows="5" required>{{ old('description', $ticket->description) }}</textarea>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Actualizar Ticket
                            </button>
                        </div>
                    </form>

                    <hr>

                    <!-- Imágenes existentes -->
<!--                     @if($ticket->images->count() > 0)
                        <div class="form-group mb-3">
                            <label>Imágenes adjuntas</label>
                            <div class="row">
                                @foreach($ticket->images as $image)
                                    <div class="col-md-3 mb-3">
                                        <div class="card">
                                            <a href="{{ route('ticket.images.show', $image) }}" target="_blank">
                                                <img src="{{ route('ticket.images.show', $image) }}" class="card-img-top" alt="{{ $image->original_name }}">
                                            </a>
                                            <div class="card-body p-2">
                                                <p class="card-text small text-truncate">{{ $image->original_name }}</p>
                                                <form action="{{ route('ticket.images.destroy', $image) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="redirect_to" value="edit">
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar esta imagen?')">
                                                        <i class="fas fa-trash"></i> Eliminar
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif -->

@if($ticket->images->count() > 0)
    <div class="form-group mb-3">
        <label>Archivos adjuntos</label>
        <div class="row">
            @foreach($ticket->images as $image)
                <div class="col-md-3 mb-3">
                    <div class="card">
<!--                         <a href="{{ route('ticket.images.show', $image) }}" target="_blank">
                            @if(Str::startsWith($image->mime_type, 'image/'))
                                <img src="{{ route('ticket.images.show', $image) }}" class="card-img-top" alt="{{ $image->original_name }}">
                            @elseif(Str::startsWith($image->mime_type, 'video/'))
                                <div class="position-relative">
                                    <img src="{{ asset('images/video-placeholder.png') }}" class="card-img-top" alt="Video">
                                    <i class="fas fa-play-circle text-white position-absolute top-50 start-50 translate-middle" style="font-size: 3rem; opacity: 0.7;"></i>
                                </div>
                            @else
                                <img src="{{ asset('images/file-placeholder.png') }}" class="card-img-top" alt="Archivo">
                            @endif
                        </a> -->
                        <a href="{{ route('ticket.images.show', $image) }}" target="_blank">
                            @if(Str::startsWith($image->mime_type, 'image/'))
                                <img src="{{ route('ticket.images.show', $image) }}"
                                    class="card-img-top img-thumbnail"
                                    alt="{{ $image->original_name }}"
                                    style="width: 100%; height: 200px; object-fit: cover;">
                            @elseif(Str::startsWith($image->mime_type, 'video/'))
                                <div class="position-relative">
                                    <img src="{{ asset('images/video-placeholder.png') }}"
                                        class="card-img-top img-thumbnail"
                                        alt="Video"
                                        style="width: 100%; height: 200px; object-fit: cover;">
                                    <i class="fas fa-play-circle text-white position-absolute top-50 start-50 translate-middle" style="font-size: 3rem; opacity: 0.7;"></i>
                                </div>
                            @else
                                <img src="{{ asset('images/file-placeholder.png') }}"
                                    class="card-img-top img-thumbnail"
                                    alt="Archivo"
                                    style="width: 100%; height: 200px; object-fit: cover;">
                            @endif
                        </a>
                        <div class="card-body p-2">
                            <p class="card-text small text-truncate">
                                {{ $image->original_name ?? $image->file_name ?? 'Archivo adjunto' }}
                            </p>
                            <form action="{{ route('ticket.images.destroy', $image) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="redirect_to" value="edit">
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este archivo?')">
                                    <i class="fas fa-trash"></i> Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif


                    <!-- Formulario separado para agregar nuevas imágenes -->
<!--                     <div class="form-group mb-4">
                        <label>Agregar nuevas imágenes</label>
                        <form action="{{ route('ticket.images.store', $ticket) }}" method="POST" enctype="multipart/form-data" class="mb-3">
                            @csrf
                            <input type="hidden" name="redirect_to" value="edit">
                            <div class="input-group mb-2">
                                <input type="file" class="form-control" id="new_images" name="images[]" multiple accept="image/*">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-upload"></i> Subir imágenes
                                </button>
                            </div>
                            <small class="form-text text-muted">Puede seleccionar múltiples imágenes. Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 2MB por imagen.</small>
                        </form>
                    </div> -->
<div class="form-group mb-4">
    <label>Agregar nuevos archivos</label>
    <form action="{{ route('ticket.images.store', $ticket) }}" method="POST" enctype="multipart/form-data" class="mb-3">
        @csrf
        <input type="hidden" name="redirect_to" value="edit">
        <div class="input-group mb-2">
            <input type="file" class="form-control" id="new_files" name="images[]" multiple accept="image/*,video/*" onchange="validateFiles(this)">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-upload"></i> Subir archivos
            </button>
        </div>
        <small class="form-text text-muted">
            Puede seleccionar múltiples imágenes o videos.<br>
            Formatos permitidos: JPG, PNG, GIF, MP4, AVI, MOV.<br>
            Tamaño máximo: 10MB por archivo.
        </small>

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
    </form>
</div>


                </div>
            </div>
        </div>
    </div>
</div>
@endsection
