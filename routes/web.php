<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CommentMediaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketCommentController;
use App\Http\Controllers\TicketImageController;
use App\Http\Controllers\UserController;

// Ruta principal
Route::get('/', function () {
    return redirect()->route('tickets.index');
});

// Rutas de autenticación
Auth::routes();

// Ruta del dashboard
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Rutas para tickets
Route::middleware(['auth'])->group(function () {
    // Tickets
    Route::resource('tickets', TicketController::class);
    
    // Comentarios de tickets
    Route::post('tickets/{ticket}/comments', [TicketCommentController::class, 'store'])->name('ticket.comments.store');
    Route::delete('comments/{comment}', [TicketCommentController::class, 'destroy'])->name('ticket.comments.destroy');
    
    // Imágenes de tickets
    Route::post('tickets/{ticket}/images', [TicketImageController::class, 'store'])->name('ticket.images.store');
    Route::get('images/{image}', [TicketImageController::class, 'show'])->name('ticket.images.show');
    Route::delete('images/{image}', [TicketImageController::class, 'destroy'])->name('ticket.images.destroy');
    
    // Archivos multimedia de tickets
    Route::get('ticket-media/{media}', [TicketImageController::class, 'show'])->name('ticket.media.show');
    Route::delete('ticket-media/{media}', [TicketImageController::class, 'destroy'])->name('ticket.media.destroy');
    
    // Medios de comentarios
    Route::post('comments/{comment}/media', [CommentMediaController::class, 'store'])->name('comment.media.store');
    Route::get('comment-media/{media}', [CommentMediaController::class, 'show'])->name('comment.media.show');
    Route::delete('comment-media/{media}', [CommentMediaController::class, 'destroy'])->name('comment.media.destroy');
    
    // Gestión de usuarios
    Route::resource('users', UserController::class);
});
