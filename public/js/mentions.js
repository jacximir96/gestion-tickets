/**
 * Sistema de menciones para comentarios
 */
document.addEventListener('DOMContentLoaded', function() {
    const commentTextarea = document.getElementById('content');
    if (!commentTextarea) return;

    const usersDataElement = document.getElementById('users-data');
    if (!usersDataElement) return;

    // Obtener la lista de usuarios del elemento data
    const users = JSON.parse(usersDataElement.getAttribute('data-users'));
    
    // Elemento para mostrar sugerencias
    let suggestionsBox = document.createElement('div');
    suggestionsBox.className = 'mentions-suggestions';
    suggestionsBox.style.display = 'none';
    commentTextarea.parentNode.appendChild(suggestionsBox);
    
    // Variables para controlar el estado
    let mentionActive = false;
    let mentionStart = 0;
    let currentQuery = '';
    let selectedIndex = 0;
    
    // Escuchar eventos de entrada en el textarea
    commentTextarea.addEventListener('input', function() {
        const cursorPos = this.selectionStart;
        const text = this.value.substring(0, cursorPos);
        
        // Buscar la última @
        const lastAtSymbol = text.lastIndexOf('@');
        
        if (lastAtSymbol !== -1 && (lastAtSymbol === 0 || text[lastAtSymbol - 1] === ' ' || text[lastAtSymbol - 1] === '\n')) {
            mentionActive = true;
            mentionStart = lastAtSymbol;
            currentQuery = text.substring(lastAtSymbol + 1);
            
            // Filtrar usuarios que coincidan con la consulta
            const filteredUsers = users.filter(user => 
                user.name.toLowerCase().includes(currentQuery.toLowerCase())
            );
            
            if (filteredUsers.length > 0 && currentQuery.length > 0) {
                showSuggestions(filteredUsers);
                selectedIndex = 0;
                highlightSuggestion();
            } else {
                hideSuggestions();
            }
        } else {
            mentionActive = false;
            hideSuggestions();
        }
    });
    
    // Manejar navegación con teclado
    commentTextarea.addEventListener('keydown', function(e) {
        if (!mentionActive || suggestionsBox.style.display === 'none') return;
        
        const suggestions = suggestionsBox.querySelectorAll('.mention-suggestion');
        
        switch (e.key) {
            case 'ArrowDown':
                e.preventDefault();
                selectedIndex = (selectedIndex + 1) % suggestions.length;
                highlightSuggestion();
                break;
                
            case 'ArrowUp':
                e.preventDefault();
                selectedIndex = (selectedIndex - 1 + suggestions.length) % suggestions.length;
                highlightSuggestion();
                break;
                
            case 'Enter':
            case 'Tab':
                e.preventDefault();
                if (suggestions[selectedIndex]) {
                    insertMention(suggestions[selectedIndex].getAttribute('data-name'));
                }
                break;
                
            case 'Escape':
                hideSuggestions();
                break;
        }
    });
    
    // Insertar mención al hacer clic
    suggestionsBox.addEventListener('click', function(e) {
        const suggestion = e.target.closest('.mention-suggestion');
        if (suggestion) {
            insertMention(suggestion.getAttribute('data-name'));
        }
    });
    
    // Mostrar sugerencias
    function showSuggestions(filteredUsers) {
        // Posicionar el cuadro de sugerencias
        const textareaRect = commentTextarea.getBoundingClientRect();
        suggestionsBox.style.position = 'absolute';
        suggestionsBox.style.width = textareaRect.width + 'px';
        suggestionsBox.style.maxHeight = '200px';
        suggestionsBox.style.overflowY = 'auto';
        suggestionsBox.style.backgroundColor = '#fff';
        suggestionsBox.style.border = '1px solid #ddd';
        suggestionsBox.style.borderRadius = '4px';
        suggestionsBox.style.boxShadow = '0 2px 5px rgba(0,0,0,0.2)';
        suggestionsBox.style.zIndex = '1000';
        
        // Generar HTML para las sugerencias
        let html = '';
        filteredUsers.forEach(user => {
            html += `<div class="mention-suggestion p-2 border-bottom" data-name="${user.name}" data-id="${user.id}">
                <strong>${user.name}</strong> <span class="text-muted">${user.email}</span>
            </div>`;
        });
        
        suggestionsBox.innerHTML = html;
        suggestionsBox.style.display = 'block';
    }
    
    // Ocultar sugerencias
    function hideSuggestions() {
        suggestionsBox.style.display = 'none';
    }
    
    // Resaltar sugerencia seleccionada
    function highlightSuggestion() {
        const suggestions = suggestionsBox.querySelectorAll('.mention-suggestion');
        suggestions.forEach((el, i) => {
            if (i === selectedIndex) {
                el.classList.add('bg-light');
            } else {
                el.classList.remove('bg-light');
            }
        });
        
        // Asegurar que la sugerencia seleccionada sea visible
        if (suggestions[selectedIndex]) {
            suggestions[selectedIndex].scrollIntoView({ block: 'nearest' });
        }
    }
    
    // Insertar mención en el textarea
    function insertMention(name) {
        const beforeMention = commentTextarea.value.substring(0, mentionStart);
        const afterMention = commentTextarea.value.substring(commentTextarea.selectionStart);
        
        commentTextarea.value = beforeMention + '@' + name + ' ' + afterMention;
        
        // Colocar el cursor después de la mención
        const newCursorPos = mentionStart + name.length + 2; // +2 por @ y espacio
        commentTextarea.setSelectionRange(newCursorPos, newCursorPos);
        
        // Ocultar sugerencias y restablecer estado
        hideSuggestions();
        mentionActive = false;
        
        // Enfocar el textarea
        commentTextarea.focus();
    }
});