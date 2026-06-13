<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Create Admin user
        $admin = User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@taskmanager.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Create regular Users
        $user1 = User::create([
            'name'     => 'Jane Doe',
            'email'    => 'jane@taskmanager.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);

        $user2 = User::create([
            'name'     => 'John Smith',
            'email'    => 'john@taskmanager.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);

        // Seed sample tasks
        $tasks = [
            [
                'title'       => 'Launch New Marketing Campaign',
                'description' => 'Plan and execute a multi-channel marketing campaign for the new product launch including email, social media, and content creation strategies.',
                'priority'    => 'high',
                'status'      => 'in_progress',
                'due_date'    => now()->addDays(15)->format('Y-m-d'),
                'assigned_to' => $user1->id,
                'ai_summary'  => 'This task requires coordinating a comprehensive multi-channel marketing campaign to support the new product launch. It involves email, social media, and content strategies. AI Priority: High',
                'ai_priority' => 'high',
            ],
            [
                'title'       => 'Develop API Endpoints for User Module',
                'description' => 'Build RESTful API endpoints for user authentication, profile management, and role-based access control with proper validation.',
                'priority'    => 'high',
                'status'      => 'in_progress',
                'due_date'    => now()->addDays(10)->format('Y-m-d'),
                'assigned_to' => $user2->id,
                'ai_summary'  => 'Development of secure RESTful API endpoints for the user module, covering authentication and RBAC. This is a critical infrastructure task requiring high attention.',
                'ai_priority' => 'high',
            ],
            [
                'title'       => 'Refactor Database Query Optimization',
                'description' => 'Review and optimize slow database queries in the reporting module to reduce load times from 8s to under 1s.',
                'priority'    => 'medium',
                'status'      => 'pending',
                'due_date'    => now()->addDays(20)->format('Y-m-d'),
                'assigned_to' => $user1->id,
                'ai_summary'  => 'Performance optimization task targeting slow queries in the reporting module. Aims to achieve 8x improvement in response time.',
                'ai_priority' => 'medium',
            ],
            [
                'title'       => 'Write Feature Tests for Task Module',
                'description' => 'Write comprehensive PHPUnit feature tests covering task CRUD operations, policy enforcement, and API endpoint validations.',
                'priority'    => 'low',
                'status'      => 'pending',
                'due_date'    => now()->addDays(25)->format('Y-m-d'),
                'assigned_to' => $user2->id,
                'ai_summary'  => 'Quality assurance task to write feature tests for the task management module, ensuring correctness of all CRUD operations and policy enforcement.',
                'ai_priority' => 'low',
            ],
            [
                'title'       => 'Deploy Application to Production',
                'description' => 'Set up Docker containers, configure Nginx, SSL certificates, and deploy the application to the production server.',
                'priority'    => 'high',
                'status'      => 'pending',
                'due_date'    => now()->addDays(5)->format('Y-m-d'),
                'assigned_to' => $admin->id,
                'ai_summary'  => 'Critical deployment task involving Docker containerization, Nginx configuration, and SSL setup for the production environment.',
                'ai_priority' => 'high',
            ],
            [
                'title'       => 'Design New Dashboard UI',
                'description' => 'Create wireframes and high-fidelity mockups for the new analytics dashboard based on user research findings.',
                'priority'    => 'medium',
                'status'      => 'completed',
                'due_date'    => now()->subDays(2)->format('Y-m-d'),
                'assigned_to' => $user1->id,
                'ai_summary'  => 'UI/UX design task completed. Dashboard wireframes and high-fidelity mockups were created based on user research insights.',
                'ai_priority' => 'medium',
            ],
        ];

        foreach ($tasks as $taskData) {
            Task::create($taskData);
        }

        $this->command->info('✅ Seeded: 3 users (admin@taskmanager.com, jane@taskmanager.com, john@taskmanager.com) | password: password');
        $this->command->info('✅ Seeded: 6 sample tasks with AI summaries');
    }
}
