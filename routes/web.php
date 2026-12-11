<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TicketAttachmentController;
use App\Http\Controllers\TicketCommentController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketOperationController;
use App\Http\Controllers\UsuarioController;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Autenticación (solo invitados)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

// Zona autenticada
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LogoutController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Gestión de usuarios — solo administradores
    Route::prefix('usuarios')->name('usuarios.')->group(function () {
        Route::get('/', [UsuarioController::class, 'index'])->name('index');
        Route::post('/', [UsuarioController::class, 'store'])->name('store');
        Route::put('/{usuario}', [UsuarioController::class, 'update'])->name('update');
        Route::patch('/{usuario}/estado', [UsuarioController::class, 'toggleStatus'])->name('estado');
    })->middleware('role:admin');

    // Gestión de categorías — solo administradores
    Route::prefix('categorias')->name('categorias.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::put('/{categoria}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{categoria}', [CategoryController::class, 'destroy'])->name('destroy');
    })->middleware('role:admin');

    // Reportes y exportación CSV — solo administradores
    Route::prefix('reportes')->name('reportes.')->middleware('role:admin')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/exportar-csv', [ReportController::class, 'exportCsv'])->name('export-csv');
    });

    // Ciclo básico de tickets — los tres roles acceden, la policy filtra cada registro
    Route::prefix('tickets')->name('tickets.')->group(function () {
        Route::get('/', [TicketController::class, 'index'])->name('index');
        Route::post('/', [TicketController::class, 'store'])->name('store');
        Route::put('/{ticket}', [TicketController::class, 'update'])->name('update');
        Route::delete('/{ticket}', [TicketController::class, 'destroy'])->name('destroy');

        // Hilo de conversación y adjuntos con descarga autorizada
        Route::post('/{ticket}/comentarios', [TicketCommentController::class, 'store'])->name('comments.store');
        Route::get('/adjuntos/{attachment}/descargar', [TicketAttachmentController::class, 'download'])->name('attachments.download');

        // Operación de soporte y confirmación del creador
        Route::post('/{ticket}/tomar', [TicketOperationController::class, 'take'])->name('tomar');
        Route::patch('/{ticket}/reasignar', [TicketOperationController::class, 'reassign'])->name('reasignar');
        Route::patch('/{ticket}/gestion', [TicketOperationController::class, 'manage'])->name('gestion');
        Route::patch('/{ticket}/cerrar', [TicketOperationController::class, 'close'])->name('cerrar');
        Route::patch('/{ticket}/reabrir', [TicketOperationController::class, 'reopen'])->name('reabrir');
        Route::post('/{ticket}/calificar', [TicketOperationController::class, 'rate'])->name('calificar');
    });

    // Bandeja de notificaciones del usuario autenticado
    Route::prefix('notificaciones')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::patch('/leer-todas', [NotificationController::class, 'markAllAsRead'])->name('read-all');
        Route::get('/{notification}/ir', [NotificationController::class, 'readAndRedirect'])->name('read-and-redirect');
        Route::patch('/{notification}/leer', [NotificationController::class, 'markAsRead'])->name('read');
    });
});
