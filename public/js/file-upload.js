/**
 * Mejorar la experiencia de carga de archivos
 */
document.addEventListener('DOMContentLoaded', function() {
    // Previsualización de imágenes y videos
    const mediaInput = document.getElementById('media');
    const previewContainer = document.getElementById('preview-container');
    
    if (!mediaInput || !previewContainer) return;
    
    // Contador para archivos
    let fileCount = 0;
    const MAX_FILES = 5;
    
    // Mostrar mensaje de límite de archivos
    const fileLimit = document.createElement('div');
    fileLimit.className = 'file-limit mb-2';
    fileLimit.innerHTML = `<small class="text-muted">0/${MAX_FILES} archivos seleccionados</small>`;
    mediaInput.parentNode.insertBefore(fileLimit, mediaInput.nextSibling);
    
    // Crear botón para agregar más archivos
    const addMoreBtn = document.createElement('button');
    addMoreBtn.type = 'button';
    addMoreBtn.className = 'btn btn-outline-primary btn-sm mt-2';
    addMoreBtn.innerHTML = '<i class="fas fa-plus me-1"></i> Agregar más archivos';
    addMoreBtn.style.display = 'none';
    mediaInput.parentNode.appendChild(addMoreBtn);
    
    // Evento para agregar más archivos
    addMoreBtn.addEventListener('click', function() {
        mediaInput.click();
    });
    
    mediaInput.addEventListener('change', function(e) {
        // Verificar si se excede el límite
        if (fileCount + this.files.length > MAX_FILES) {
            alert(`Solo puede subir un máximo de ${MAX_FILES} archivos.`);
            return;
        }
        
        // Procesar cada archivo
        for (let i = 0; i < this.files.length; i++) {
            const file = this.files[i];
            const fileType = file.type.split('/')[0];
            
            if (fileType !== 'image' && fileType !== 'video') {
                alert(`El archivo "${file.name}" no es una imagen o video.`);
                continue;
            }
            
            // Crear contenedor para la previsualización
            const previewItem = document.createElement('div');
            previewItem.className = 'preview-item position-relative me-2 mb-2';
            
            // Crear elemento de previsualización según el tipo
            if (fileType === 'image') {
                const img = document.createElement('img');
                img.className = 'media-preview';
                img.file = file;
                previewItem.appendChild(img);
                
                const reader = new FileReader();
                reader.onload = (function(aImg) {
                    return function(e) {
                        aImg.src = e.target.result;
                    };
                })(img);
                reader.readAsDataURL(file);
            } else if (fileType === 'video') {
                const video = document.createElement('video');
                video.className = 'media-preview';
                video.controls = true;
                previewItem.appendChild(video);
                
                const reader = new FileReader();
                reader.onload = (function(aVideo) {
                    return function(e) {
                        aVideo.src = e.target.result;
                    };
                })(video);
                reader.readAsDataURL(file);
            }
            
            // Botón para eliminar
            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'btn btn-danger btn-sm position-absolute top-0 end-0';
            removeBtn.innerHTML = '<i class="fas fa-times"></i>';
            removeBtn.style.borderRadius = '50%';
            removeBtn.style.padding = '0.2rem 0.4rem';
            removeBtn.style.margin = '2px';
            
            removeBtn.addEventListener('click', function() {
                previewItem.remove();
                fileCount--;
                updateFileCount();
                
                // Mostrar el input si se eliminan todos los archivos
                if (fileCount === 0) {
                    mediaInput.value = '';
                    mediaInput.style.display = 'block';
                    addMoreBtn.style.display = 'none';
                }
            });
            
            previewItem.appendChild(removeBtn);
            previewContainer.appendChild(previewItem);
            fileCount++;
        }
        
        updateFileCount();
        
        // Ocultar el input y mostrar el botón de agregar más
        if (fileCount > 0) {
            mediaInput.style.display = 'none';
            addMoreBtn.style.display = 'inline-block';
        }
    });
    
    // Actualizar contador de archivos
    function updateFileCount() {
        fileLimit.innerHTML = `<small class="text-muted">${fileCount}/${MAX_FILES} archivos seleccionados</small>`;
        
        // Deshabilitar el botón si se alcanza el límite
        if (fileCount >= MAX_FILES) {
            addMoreBtn.disabled = true;
            addMoreBtn.classList.add('disabled');
        } else {
            addMoreBtn.disabled = false;
            addMoreBtn.classList.remove('disabled');
        }
    }
});