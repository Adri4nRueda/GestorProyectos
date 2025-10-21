<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Carbon\Carbon;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     * SQL: SELECT projects.*, users.name as owner_name,
     *      COUNT(tasks.id) as total_tasks,
     *      COUNT(CASE WHEN tasks.status = 'completed' THEN 1 END) as completed_tasks
     *      FROM projects
     *      LEFT JOIN project_members ON projects.id = project_members.project_id
     *      LEFT JOIN users ON projects.owner_id = users.id
     *      LEFT JOIN tasks ON projects.id = tasks.project_id
     *      WHERE project_members.user_id = ? OR projects.owner_id = ?
     *      GROUP BY projects.id
     */
    public function index()
    {
        $userId = Auth::id();

        $projects = DB::select("
            SELECT
                projects.*,
                users.name as owner_name,
                COUNT(tasks.id) as total_tasks,
                COUNT(CASE WHEN tasks.status = 'completed' THEN 1 END) as completed_tasks,
                ROUND(
                    CASE
                        WHEN COUNT(tasks.id) > 0
                        THEN (COUNT(CASE WHEN tasks.status = 'completed' THEN 1 END) * 100.0 / COUNT(tasks.id))
                        ELSE 0
                    END, 2
                ) as progress_percentage
            FROM projects
            LEFT JOIN project_members ON projects.id = project_members.project_id
            LEFT JOIN users ON projects.owner_id = users.id
            LEFT JOIN tasks ON projects.id = tasks.project_id
            WHERE project_members.user_id = ? OR projects.owner_id = ?
            GROUP BY projects.id, projects.name, projects.description, projects.status,
                     projects.priority, projects.start_date, projects.end_date,
                     projects.budget, projects.owner_id, projects.created_at,
                     projects.updated_at, users.name
            ORDER BY projects.created_at DESC
        ", [$userId, $userId]);

        return Inertia::render('Projects/Index', [
            'projects' => $projects
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Projects/Create');
    }

    /**
     * Store a newly created resource in storage.
     * SQL: INSERT INTO projects (name, description, status, priority, start_date, end_date, budget, owner_id, created_at, updated_at)
     *      VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:planning,active,on_hold,completed,cancelled',
            'priority' => 'required|in:low,medium,high,critical',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'budget' => 'nullable|numeric|min:0',
        ]);

        $now = Carbon::now();
        $userId = Auth::id();

        // Insertar proyecto con SQL raw
        $projectId = DB::table('projects')->insertGetId([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status,
            'priority' => $request->priority,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'budget' => $request->budget,
            'owner_id' => $userId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Agregar el creador como owner en project_members
        DB::table('project_members')->insert([
            'project_id' => $projectId,
            'user_id' => $userId,
            'role' => 'owner',
            'joined_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Crear notificación para el creador del proyecto
        DB::table('notifications')->insert([
            'user_id' => $userId,
            'type' => 'project_created',
            'title' => '🎉 Proyecto Creado',
            'message' => 'Has creado exitosamente el proyecto: ' . $request->name,
            'data' => json_encode([
                'project_id' => $projectId,
                'project_name' => $request->name,
                'action_url' => route('projects.show', $projectId)
            ]),
            'read' => false,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return redirect()->route('projects.index')
            ->with('success', 'Proyecto creado exitosamente.')
            ->with('notification', [
                'type' => 'project_created',
                'title' => '🎉 Proyecto Creado',
                'message' => 'Has creado exitosamente el proyecto: ' . $request->name,
                'show_bell' => true
            ]);
    }

    /**
     * Display the specified resource.
     * SQL: SELECT projects.*, users.name as owner_name FROM projects
     *      JOIN users ON projects.owner_id = users.id
     *      WHERE projects.id = ? AND (projects.owner_id = ? OR EXISTS(
     *          SELECT 1 FROM project_members WHERE project_id = ? AND user_id = ?
     *      ))
     */
    public function show(string $id)
    {
        $userId = Auth::id();

        // Verificar acceso al proyecto
        $project = DB::select("
            SELECT
                projects.*,
                users.name as owner_name
            FROM projects
            JOIN users ON projects.owner_id = users.id
            LEFT JOIN project_members ON projects.id = project_members.project_id
            WHERE projects.id = ?
            AND (projects.owner_id = ? OR project_members.user_id = ?)
            GROUP BY projects.id
        ", [$id, $userId, $userId]);

        if (empty($project)) {
            abort(404, 'Proyecto no encontrado o sin acceso.');
        }

        $project = $project[0];

        // Obtener tareas del proyecto
        $tasks = DB::select("
            SELECT
                tasks.*,
                assigned_user.name as assigned_to_name,
                creator_user.name as created_by_name
            FROM tasks
            LEFT JOIN users as assigned_user ON tasks.assigned_to = assigned_user.id
            LEFT JOIN users as creator_user ON tasks.created_by = creator_user.id
            WHERE tasks.project_id = ?
            ORDER BY tasks.created_at DESC
        ", [$id]);

        // Obtener miembros del proyecto
        $members = DB::select("
            SELECT
                project_members.*,
                users.name as user_name,
                users.email as user_email
            FROM project_members
            JOIN users ON project_members.user_id = users.id
            WHERE project_members.project_id = ?
            ORDER BY project_members.role, users.name
        ", [$id]);

        // Estadísticas del proyecto
        $stats = DB::select("
            SELECT
                COUNT(*) as total_tasks,
                COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_tasks,
                COUNT(CASE WHEN status = 'in_progress' THEN 1 END) as in_progress_tasks,
                COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed_tasks,
                SUM(COALESCE(estimated_hours, 0)) as total_estimated_hours,
                SUM(COALESCE(actual_hours, 0)) as total_actual_hours
            FROM tasks
            WHERE project_id = ?
        ", [$id]);

        return Inertia::render('Projects/Show', [
            'project' => $project,
            'tasks' => $tasks,
            'members' => $members,
            'stats' => $stats[0] ?? null,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $userId = Auth::id();

        // Solo el owner puede editar el proyecto
        $project = DB::select("
            SELECT projects.*
            FROM projects
            WHERE projects.id = ? AND projects.owner_id = ?
        ", [$id, $userId]);

        if (empty($project)) {
            abort(403, 'No tienes permisos para editar este proyecto.');
        }

        return Inertia::render('Projects/Edit', [
            'project' => $project[0]
        ]);
    }

    /**
     * Update the specified resource in storage.
     * SQL: UPDATE projects SET name=?, description=?, status=?, priority=?,
     *      start_date=?, end_date=?, budget=?, updated_at=NOW()
     *      WHERE id=? AND owner_id=?
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:planning,active,on_hold,completed,cancelled',
            'priority' => 'required|in:low,medium,high,critical',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'budget' => 'nullable|numeric|min:0',
        ]);

        $userId = Auth::id();
        $now = Carbon::now();

        // Actualizar solo si es el owner
        $updated = DB::update("
            UPDATE projects
            SET name = ?, description = ?, status = ?, priority = ?,
                start_date = ?, end_date = ?, budget = ?, updated_at = ?
            WHERE id = ? AND owner_id = ?
        ", [
            $request->name,
            $request->description,
            $request->status,
            $request->priority,
            $request->start_date,
            $request->end_date,
            $request->budget,
            $now,
            $id,
            $userId
        ]);

        if (!$updated) {
            abort(403, 'No tienes permisos para actualizar este proyecto.');
        }

        return redirect()->route('projects.show', $id)
            ->with('success', 'Proyecto actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     * SQL: DELETE FROM projects WHERE id = ? AND owner_id = ?
     * Note: Las foreign keys en cascade eliminarán automáticamente las relaciones
     */
    public function destroy(string $id)
    {
        $userId = Auth::id();

        // Eliminar solo si es el owner (las FK cascade eliminarán las relaciones)
        $deleted = DB::delete("
            DELETE FROM projects
            WHERE id = ? AND owner_id = ?
        ", [$id, $userId]);

        if (!$deleted) {
            abort(403, 'No tienes permisos para eliminar este proyecto.');
        }

        return redirect()->route('projects.index')
            ->with('success', 'Proyecto eliminado exitosamente.');
    }
}
