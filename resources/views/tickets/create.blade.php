@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>{{ __('Crear Nuevo Ticket') }}</span>
                    <a href="{{ route('tickets.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> {{ __('Volver') }}
                    </a>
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

                    <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="title">Título</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="category_id">Categoría</label>
                            <select class="form-control" id="category_id" name="category_id" required>
                                <option value="">Seleccione una categoría</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="assigned_to">Asignar a</label>
                            <select class="form-control" id="assigned_to" name="assigned_to">
                                <option value="">Sin asignar</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="description">Descripción</label>
                            <textarea class="form-control" id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
                        </div>

                        <div class="form-group mb-3">
                            <label for="images">Archivos (imágenes o videos)</label>
                            <input type="file" class="form-control" id="images" name="images[]" multiple accept="image/*,video/*" onchange="validateFiles(this)">
                            <small class="form-text text-muted">Formatos permitidos: JPG, PNG, GIF, MP4, AVI, MOV. Máx: 10MB por archivo.</small>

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

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Crear Ticket
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection