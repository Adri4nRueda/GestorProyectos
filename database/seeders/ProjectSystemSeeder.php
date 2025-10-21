<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = \Carbon\Carbon::now();

        // 1. Crear proyectos de ejemplo completos
        $projects = [
            [
                'id' => 1,
                'name' => 'Sistema de Gestión Empresarial',
                'description' => 'Desarrollo de un sistema completo de gestión para la empresa con módulos de proyectos, tareas y reportes.',
                'status' => 'active',
                'priority' => 'high',
                'start_date' => $now->copy()->subDays(30)->toDateString(),
                'end_date' => $now->copy()->addDays(60)->toDateString(),
                'budget' => 50000.00,
                'owner_id' => 1, // admin@sistema.com
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'name' => 'Página Web Corporativa',
                'description' => 'Diseño y desarrollo de la nueva página web corporativa con diseño responsive y CMS integrado.',
                'status' => 'planning',
                'priority' => 'medium',
                'start_date' => $now->copy()->addDays(15)->toDateString(),
                'end_date' => $now->copy()->addDays(45)->toDateString(),
                'budget' => 15000.00,
                'owner_id' => 2, // test@sistema.com
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'name' => 'App Móvil de Ventas',
                'description' => 'Aplicación móvil para el equipo de ventas con sincronización offline y reportes en tiempo real.',
                'status' => 'completed',
                'priority' => 'high',
                'start_date' => $now->copy()->subDays(90)->toDateString(),
                'end_date' => $now->copy()->subDays(10)->toDateString(),
                'budget' => 35000.00,
                'owner_id' => 1,
                'created_at' => $now->copy()->subDays(90),
                'updated_at' => $now->copy()->subDays(10),
            ],
        ];

        \DB::table('projects')->delete(); // Limpiar proyectos vacíos
        \DB::table('projects')->insert($projects);

        // 2. Crear miembros del proyecto
        $projectMembers = [
            // Proyecto 1
            ['project_id' => 1, 'user_id' => 1, 'role' => 'owner', 'joined_at' => $now, 'created_at' => $now, 'updated_at' => $now],
            ['project_id' => 1, 'user_id' => 2, 'role' => 'member', 'joined_at' => $now, 'created_at' => $now, 'updated_at' => $now],

            // Proyecto 2
            ['project_id' => 2, 'user_id' => 2, 'role' => 'owner', 'joined_at' => $now, 'created_at' => $now, 'updated_at' => $now],
            ['project_id' => 2, 'user_id' => 1, 'role' => 'admin', 'joined_at' => $now, 'created_at' => $now, 'updated_at' => $now],

            // Proyecto 3
            ['project_id' => 3, 'user_id' => 1, 'role' => 'owner', 'joined_at' => $now->subDays(90), 'created_at' => $now->subDays(90), 'updated_at' => $now],
        ];

        \DB::table('project_members')->insert($projectMembers);

        // 3. Crear tareas de ejemplo
        $tasks = [
            [
                'project_id' => 1,
                'title' => 'Diseñar base de datos',
                'description' => 'Crear el esquema completo de la base de datos con todas las relaciones necesarias.',
                'status' => 'completed',
                'priority' => 'high',
                'assigned_to' => 1,
                'created_by' => 1,
                'due_date' => $now->subDays(25)->toDateString(),
                'completed_at' => $now->subDays(23),
                'estimated_hours' => 16,
                'actual_hours' => 18,
                'created_at' => $now->subDays(30),
                'updated_at' => $now->subDays(23),
            ],
            [
                'project_id' => 1,
                'title' => 'Desarrollar API REST',
                'description' => 'Implementar todas las rutas de la API con autenticación y documentación.',
                'status' => 'in_progress',
                'priority' => 'high',
                'assigned_to' => 1,
                'created_by' => 1,
                'due_date' => $now->addDays(10)->toDateString(),
                'completed_at' => null,
                'estimated_hours' => 40,
                'actual_hours' => 25,
                'created_at' => $now->subDays(20),
                'updated_at' => $now->subDays(1),
            ],
        ];

        \DB::table('tasks')->insert($tasks);

        // 4. Crear etiquetas de ejemplo
        $tags = [
            ['name' => 'Frontend', 'color' => '#3B82F6', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Backend', 'color' => '#10B981', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Urgente', 'color' => '#EF4444', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Diseño', 'color' => '#8B5CF6', 'created_at' => $now, 'updated_at' => $now],
        ];

        \DB::table('tags')->insert($tags);

        // 5. Crear notificaciones de ejemplo
        $notifications = [
            [
                'user_id' => 1,
                'type' => 'task_assigned',
                'title' => 'Nueva tarea asignada',
                'message' => 'Se te ha asignado la tarea "Desarrollar API REST" en el proyecto Sistema de Gestión Empresarial.',
                'data' => json_encode(['task_id' => 2, 'project_id' => 1]),
                'read_at' => null,
                'created_at' => $now->subDays(20),
                'updated_at' => $now->subDays(20),
            ],
            [
                'user_id' => 2,
                'type' => 'project_invite',
                'title' => 'Invitación a proyecto',
                'message' => 'Has sido invitado al proyecto "Sistema de Gestión Empresarial" como miembro del equipo.',
                'data' => json_encode(['project_id' => 1]),
                'read_at' => $now->subDays(18),
                'created_at' => $now->subDays(19),
                'updated_at' => $now->subDays(18),
            ],
        ];

        \DB::table('notifications')->insert($notifications);
    }
}
