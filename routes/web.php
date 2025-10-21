<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => false, // Sistema cerrado - no se permite registro público
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    // **RUTAS DEL SISTEMA DE PROYECTOS**

    // Rutas de Proyectos
    Route::resource('projects', App\Http\Controllers\ProjectController::class);

    // Rutas de Tareas
    Route::resource('tasks', App\Http\Controllers\TaskController::class);

    // Rutas específicas adicionales
    Route::group(['prefix' => 'projects/{project}'], function () {
        // Crear tarea dentro de un proyecto específico
        Route::get('/tasks/create', [App\Http\Controllers\TaskController::class, 'create'])->name('projects.tasks.create');
        Route::post('/tasks', [App\Http\Controllers\TaskController::class, 'store'])->name('projects.tasks.store');

        // Gestión de miembros del proyecto
        Route::get('/members', [App\Http\Controllers\ProjectController::class, 'members'])->name('projects.members');
        Route::post('/members', [App\Http\Controllers\ProjectController::class, 'addMember'])->name('projects.members.add');
        Route::delete('/members/{user}', [App\Http\Controllers\ProjectController::class, 'removeMember'])->name('projects.members.remove');
    });

    // Rutas de API para búsquedas AJAX
    Route::group(['prefix' => 'api'], function () {
        // Notificaciones
        Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('api.notifications.index');
        Route::get('/notifications/unread', [App\Http\Controllers\NotificationController::class, 'unread'])->name('api.notifications.unread');
        Route::patch('/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('api.notifications.read');
        Route::patch('/notifications/read-all', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('api.notifications.read-all');
        Route::delete('/notifications/{id}', [App\Http\Controllers\NotificationController::class, 'destroy'])->name('api.notifications.destroy');

        // Buscar usuarios para asignar a tareas
        Route::get('/users/search', function () {
            $search = request('q');
            $users = DB::select("
                SELECT id, name, email
                FROM users
                WHERE name LIKE ? OR email LIKE ?
                LIMIT 10
            ", ["%{$search}%", "%{$search}%"]);

            return response()->json($users);
        })->name('api.users.search');

        // Estadísticas del dashboard
        Route::get('/dashboard/stats', function () {
            $userId = Auth::id();

            $stats = DB::select("
                SELECT
                    COUNT(DISTINCT projects.id) as total_projects,
                    COUNT(DISTINCT CASE WHEN projects.status = 'active' THEN projects.id END) as active_projects,
                    COUNT(DISTINCT tasks.id) as total_tasks,
                    COUNT(DISTINCT CASE WHEN tasks.status = 'completed' THEN tasks.id END) as completed_tasks,
                    COUNT(DISTINCT CASE WHEN tasks.assigned_to = ? AND tasks.status != 'completed' THEN tasks.id END) as pending_tasks
                FROM projects
                LEFT JOIN project_members ON projects.id = project_members.project_id
                LEFT JOIN tasks ON projects.id = tasks.project_id
                WHERE projects.owner_id = ? OR project_members.user_id = ?
            ", [$userId, $userId, $userId]);

            return response()->json($stats[0] ?? null);
        })->name('api.dashboard.stats');
    });
});
