<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Carbon\Carbon;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     * SQL: SELECT tasks.*, projects.name as project_name, assigned_user.name as assigned_to_name
     *      FROM tasks
     *      JOIN projects ON tasks.project_id = projects.id
     *      LEFT JOIN users as assigned_user ON tasks.assigned_to = assigned_user.id
     *      WHERE tasks.assigned_to = ? OR tasks.created_by = ? OR EXISTS(
     *          SELECT 1 FROM project_members WHERE project_id = projects.id AND user_id = ?
     *      )
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        // Filtros opcionales
        $status = $request->get('status');
        $priority = $request->get('priority');
        $projectId = $request->get('project_id');
        $assignedToMe = $request->get('assigned_to') === 'me';

        $sql = "
            SELECT
                tasks.*,
                projects.name as project_name,
                assigned_user.name as assigned_to_name,
                creator_user.name as created_by_name
            FROM tasks
            JOIN projects ON tasks.project_id = projects.id
            LEFT JOIN users as assigned_user ON tasks.assigned_to = assigned_user.id
            LEFT JOIN users as creator_user ON tasks.created_by = creator_user.id
            LEFT JOIN project_members ON projects.id = project_members.project_id
            WHERE (
                tasks.assigned_to = ?
                OR tasks.created_by = ?
                OR projects.owner_id = ?
                OR project_members.user_id = ?
            )
        ";

        $params = [$userId, $userId, $userId, $userId];

        if ($status) {
            $sql .= " AND tasks.status = ?";
            $params[] = $status;
        }

        if ($priority) {
            $sql .= " AND tasks.priority = ?";
            $params[] = $priority;
        }

        if ($projectId) {
            $sql .= " AND tasks.project_id = ?";
            $params[] = $projectId;
        }

        if ($assignedToMe) {
            $sql .= " AND tasks.assigned_to = ?";
            $params[] = $userId;
        }

        $sql .= " GROUP BY tasks.id ORDER BY tasks.created_at DESC";

        $tasks = DB::select($sql, $params);

        // Obtener proyectos para los filtros
        $projects = DB::select("
            SELECT DISTINCT p.id, p.name
            FROM projects p
            LEFT JOIN project_members pm ON p.id = pm.project_id
            WHERE p.owner_id = ? OR pm.user_id = ?
            ORDER BY p.name
        ", [$userId, $userId]);

        // Obtener usuarios para los filtros
        $users = DB::select("
            SELECT DISTINCT u.id, u.name
            FROM users u
            WHERE u.id IN (
                SELECT DISTINCT pm.user_id
                FROM project_members pm
                JOIN projects p ON pm.project_id = p.id
                WHERE p.owner_id = ? OR pm.project_id IN (
                    SELECT project_id FROM project_members WHERE user_id = ?
                )
                UNION
                SELECT DISTINCT p.owner_id
                FROM projects p
                LEFT JOIN project_members pm ON p.id = pm.project_id
                WHERE p.owner_id = ? OR pm.user_id = ?
                UNION
                SELECT ?
            )
            ORDER BY u.name
        ", [$userId, $userId, $userId, $userId, $userId]);

        return Inertia::render('Tasks/Index', [
            'tasks' => $tasks,
            'projects' => $projects,
            'users' => $users,
            'filters' => [
                'status' => $status,
                'priority' => $priority,
                'project_id' => $projectId,
            ]
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $userId = Auth::id();
        $projectId = $request->get('project_id');

        // Obtener proyectos donde el usuario tiene acceso
        $projects = DB::select("
            SELECT DISTINCT p.id, p.name
            FROM projects p
            LEFT JOIN project_members pm ON p.id = pm.project_id
            WHERE p.owner_id = ? OR pm.user_id = ?
            ORDER BY p.name
        ", [$userId, $userId]);

        // Si se especifica un proyecto, verificar acceso
        $selectedProject = null;
        if ($projectId) {
            $selectedProject = collect($projects)->firstWhere('id', $projectId);
            if (!$selectedProject) {
                abort(403, 'No tienes acceso a este proyecto.');
            }
        }

        // Obtener usuarios disponibles para asignación (miembros de proyectos del usuario)
        $users = DB::select("
            SELECT DISTINCT u.id, u.name
            FROM users u
            WHERE u.id IN (
                SELECT DISTINCT pm.user_id
                FROM project_members pm
                JOIN projects p ON pm.project_id = p.id
                WHERE p.owner_id = ? OR pm.project_id IN (
                    SELECT project_id FROM project_members WHERE user_id = ?
                )
                UNION
                SELECT DISTINCT p.owner_id
                FROM projects p
                LEFT JOIN project_members pm ON p.id = pm.project_id
                WHERE p.owner_id = ? OR pm.user_id = ?
                UNION
                SELECT ?
            )
            ORDER BY u.name
        ", [$userId, $userId, $userId, $userId, $userId]);

        return Inertia::render('Tasks/Create', [
            'projects' => $projects,
            'project' => $selectedProject,
            'users' => $users
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * SQL: INSERT INTO tasks (project_id, title, description, status, priority, assigned_to, created_by, due_date, estimated_hours, created_at, updated_at)
     *      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
     */
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,review,completed',
            'priority' => 'required|in:low,medium,high,critical',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
            'estimated_hours' => 'nullable|integer|min:1',
        ]);

        $userId = Auth::id();
        $now = Carbon::now();

        // Verificar acceso al proyecto
        $hasAccess = DB::select("
            SELECT 1 FROM projects
            LEFT JOIN project_members ON projects.id = project_members.project_id
            WHERE projects.id = ?
            AND (projects.owner_id = ? OR project_members.user_id = ?)
        ", [$request->project_id, $userId, $userId]);

        if (empty($hasAccess)) {
            abort(403, 'No tienes acceso a este proyecto.');
        }

        // Insertar tarea
        $taskId = DB::table('tasks')->insertGetId([
            'project_id' => $request->project_id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'priority' => $request->priority,
            'assigned_to' => $request->assigned_to,
            'created_by' => $userId,
            'due_date' => $request->due_date,
            'estimated_hours' => $request->estimated_hours,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Tarea creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $userId = Auth::id();

        // Obtener tarea con información relacionada
        $task = DB::select("
            SELECT
                t.*,
                p.name as project_name,
                p.id as project_id,
                au.name as assigned_to_name,
                au.email as assigned_to_email,
                cu.name as created_by_name,
                cu.email as created_by_email
            FROM tasks t
            JOIN projects p ON t.project_id = p.id
            LEFT JOIN users au ON t.assigned_to = au.id
            LEFT JOIN users cu ON t.created_by = cu.id
            LEFT JOIN project_members pm ON p.id = pm.project_id
            WHERE t.id = ?
            AND (
                t.assigned_to = ?
                OR t.created_by = ?
                OR p.owner_id = ?
                OR pm.user_id = ?
            )
            GROUP BY t.id
        ", [$id, $userId, $userId, $userId, $userId]);

        if (empty($task)) {
            abort(404, 'Tarea no encontrada o sin acceso.');
        }

        $task = $task[0];

        // Obtener comentarios de la tarea (si existen)
        $comments = DB::select("
            SELECT c.*, u.name as user_name
            FROM comments c
            JOIN users u ON c.user_id = u.id
            WHERE c.commentable_type = 'App\\Models\\Task'
            AND c.commentable_id = ?
            ORDER BY c.created_at DESC
        ", [$id]);

        // Obtener archivos adjuntos (si existen)
        $attachments = DB::select("
            SELECT fa.*
            FROM file_attachments fa
            WHERE fa.attachable_type = 'App\\Models\\Task'
            AND fa.attachable_id = ?
            ORDER BY fa.created_at DESC
        ", [$id]);

        // Obtener usuarios disponibles para reasignación
        $users = DB::select("
            SELECT DISTINCT u.id, u.name
            FROM users u
            JOIN project_members pm ON u.id = pm.user_id
            WHERE pm.project_id = ?
            UNION
            SELECT u.id, u.name FROM users u
            JOIN projects p ON u.id = p.owner_id
            WHERE p.id = ?
            ORDER BY name
        ", [$task->project_id, $task->project_id]);

        return Inertia::render('Tasks/Show', [
            'task' => $task,
            'comments' => $comments,
            'attachments' => $attachments,
            'users' => $users
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $userId = Auth::id();

        // Obtener tarea con verificación de acceso
        $task = DB::select("
            SELECT
                t.*,
                p.name as project_name,
                p.id as project_id
            FROM tasks t
            JOIN projects p ON t.project_id = p.id
            LEFT JOIN project_members pm ON p.id = pm.project_id
            WHERE t.id = ?
            AND (
                t.assigned_to = ?
                OR t.created_by = ?
                OR p.owner_id = ?
                OR pm.user_id = ?
            )
            GROUP BY t.id
        ", [$id, $userId, $userId, $userId, $userId]);

        if (empty($task)) {
            abort(404, 'Tarea no encontrada o sin acceso.');
        }

        $task = $task[0];

        // Obtener usuarios disponibles para asignación
        $users = DB::select("
            SELECT DISTINCT u.id, u.name
            FROM users u
            WHERE u.id IN (
                SELECT pm.user_id FROM project_members pm WHERE pm.project_id = ?
                UNION
                SELECT p.owner_id FROM projects p WHERE p.id = ?
            )
            ORDER BY u.name
        ", [$task->project_id, $task->project_id]);

        return Inertia::render('Tasks/Edit', [
            'task' => $task,
            'users' => $users
        ]);
    }

    /**
     * Update the specified resource in storage.
     * SQL: UPDATE tasks SET title=?, description=?, status=?, priority=?, assigned_to=?, due_date=?, estimated_hours=?, updated_at=NOW()
     *      WHERE id=? AND EXISTS(SELECT 1 FROM projects LEFT JOIN project_members ON projects.id = project_members.project_id
     *      WHERE projects.id = tasks.project_id AND (projects.owner_id = ? OR project_members.user_id = ?))
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,review,completed',
            'priority' => 'required|in:low,medium,high,critical',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
            'estimated_hours' => 'nullable|integer|min:1',
            'actual_hours' => 'nullable|integer|min:1',
        ]);

        $userId = Auth::id();
        $now = Carbon::now();

        // Marcar como completada si cambia a completed
        $completedAt = null;
        if ($request->status === 'completed') {
            $completedAt = $now;
        }

        // Actualizar solo si tiene acceso al proyecto
        $updated = DB::update("
            UPDATE tasks
            SET title = ?, description = ?, status = ?, priority = ?,
                assigned_to = ?, due_date = ?, estimated_hours = ?,
                actual_hours = ?, completed_at = ?, updated_at = ?
            WHERE id = ?
            AND EXISTS(
                SELECT 1 FROM projects
                LEFT JOIN project_members ON projects.id = project_members.project_id
                WHERE projects.id = tasks.project_id
                AND (projects.owner_id = ? OR project_members.user_id = ?)
            )
        ", [
            $request->title,
            $request->description,
            $request->status,
            $request->priority,
            $request->assigned_to,
            $request->due_date,
            $request->estimated_hours,
            $request->actual_hours,
            $completedAt,
            $now,
            $id,
            $userId,
            $userId
        ]);

        if (!$updated) {
            abort(403, 'No tienes permisos para actualizar esta tarea.');
        }

        // Obtener el project_id para redireccionar
        $task = DB::select("SELECT project_id FROM tasks WHERE id = ?", [$id]);

        return redirect()->route('tasks.show', $id)
            ->with('success', 'Tarea actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     * SQL: DELETE FROM tasks WHERE id = ? AND EXISTS(
     *          SELECT 1 FROM projects LEFT JOIN project_members ON projects.id = project_members.project_id
     *          WHERE projects.id = tasks.project_id AND (projects.owner_id = ? OR project_members.user_id = ?)
     *      )
     */
    public function destroy(string $id)
    {
        $userId = Auth::id();

        // Obtener project_id antes de eliminar
        $task = DB::select("SELECT project_id FROM tasks WHERE id = ?", [$id]);

        if (empty($task)) {
            abort(404, 'Tarea no encontrada.');
        }

        $projectId = $task[0]->project_id;

        // Eliminar solo si tiene acceso al proyecto
        $deleted = DB::delete("
            DELETE FROM tasks
            WHERE id = ?
            AND EXISTS(
                SELECT 1 FROM projects
                LEFT JOIN project_members ON projects.id = project_members.project_id
                WHERE projects.id = ?
                AND (projects.owner_id = ? OR project_members.user_id = ?)
            )
        ", [$id, $projectId, $userId, $userId]);

        if (!$deleted) {
            abort(403, 'No tienes permisos para eliminar esta tarea.');
        }

        return redirect()->route('tasks.index')
            ->with('success', 'Tarea eliminada exitosamente.');
    }
}
