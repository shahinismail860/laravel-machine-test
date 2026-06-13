<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name'     => 'Admin',
            'email'    => 'admin@test.com',
            'password' => bcrypt('password'),
            'role'     => 'admin',
        ]);

        $this->user = User::create([
            'name'     => 'Regular User',
            'email'    => 'user@test.com',
            'password' => bcrypt('password'),
            'role'     => 'user',
        ]);
    }

    /** ─────────── Auth Tests ─────────── */

    public function test_guest_cannot_view_task_list(): void
    {
        $response = $this->get(route('tasks.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_task_list(): void
    {
        $response = $this->actingAs($this->user)->get(route('tasks.index'));
        $response->assertOk();
    }

    /** ─────────── Policy Tests ─────────── */

    public function test_only_admin_can_create_task(): void
    {
        $this->actingAs($this->user)
            ->get(route('tasks.create'))
            ->assertForbidden();

        $this->actingAs($this->admin)
            ->get(route('tasks.create'))
            ->assertOk();
    }

    public function test_user_can_view_own_task_only(): void
    {
        $ownTask = Task::create([
            'title'       => 'My Task',
            'description' => 'Test task',
            'priority'    => 'low',
            'status'      => 'pending',
            'due_date'    => now()->addDays(5)->format('Y-m-d'),
            'assigned_to' => $this->user->id,
        ]);

        $otherTask = Task::create([
            'title'       => 'Other Task',
            'description' => 'Another test task',
            'priority'    => 'medium',
            'status'      => 'pending',
            'due_date'    => now()->addDays(5)->format('Y-m-d'),
            'assigned_to' => $this->admin->id,
        ]);

        $this->actingAs($this->user)
            ->get(route('tasks.show', $ownTask->id))
            ->assertOk();

        $this->actingAs($this->user)
            ->get(route('tasks.show', $otherTask->id))
            ->assertForbidden();
    }

    public function test_admin_can_view_any_task(): void
    {
        $task = Task::create([
            'title'       => 'Any Task',
            'description' => 'Test',
            'priority'    => 'low',
            'status'      => 'pending',
            'due_date'    => now()->addDays(5)->format('Y-m-d'),
            'assigned_to' => $this->user->id,
        ]);

        $this->actingAs($this->admin)
            ->get(route('tasks.show', $task->id))
            ->assertOk();
    }

    /** ─────────── CRUD Tests ─────────── */

    public function test_admin_can_create_task(): void
    {
        $this->actingAs($this->admin)
            ->post(route('tasks.store'), [
                'title'       => 'Test Task Creation',
                'description' => 'A well described test task.',
                'priority'    => 'high',
                'status'      => 'pending',
                'due_date'    => now()->addDays(10)->format('Y-m-d'),
                'assigned_to' => $this->user->id,
            ])
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', ['title' => 'Test Task Creation']);
    }

    public function test_user_cannot_create_task(): void
    {
        $this->actingAs($this->user)
            ->post(route('tasks.store'), [
                'title'       => 'Unauthorized Task',
                'description' => 'Should fail.',
                'priority'    => 'medium',
                'status'      => 'pending',
                'due_date'    => now()->addDays(5)->format('Y-m-d'),
                'assigned_to' => $this->user->id,
            ])
            ->assertForbidden();
    }

    public function test_admin_can_delete_task(): void
    {
        $task = Task::create([
            'title'       => 'Delete Me',
            'description' => 'This will be deleted.',
            'priority'    => 'low',
            'status'      => 'pending',
            'due_date'    => now()->addDays(3)->format('Y-m-d'),
            'assigned_to' => $this->user->id,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('tasks.destroy', $task->id))
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_user_cannot_delete_task(): void
    {
        $task = Task::create([
            'title'       => 'Cannot Delete',
            'description' => 'User should not delete this.',
            'priority'    => 'low',
            'status'      => 'pending',
            'due_date'    => now()->addDays(3)->format('Y-m-d'),
            'assigned_to' => $this->user->id,
        ]);

        $this->actingAs($this->user)
            ->delete(route('tasks.destroy', $task->id))
            ->assertForbidden();
    }

    /** ─────────── API Tests ─────────── */

    public function test_api_tasks_endpoint_requires_auth(): void
    {
        $this->getJson('/api/tasks')
            ->assertUnauthorized();
    }

    public function test_api_returns_tasks_for_authenticated_user(): void
    {
        Task::create([
            'title'       => 'API Task',
            'description' => 'API test task.',
            'priority'    => 'medium',
            'status'      => 'pending',
            'due_date'    => now()->addDays(7)->format('Y-m-d'),
            'assigned_to' => $this->user->id,
        ]);

        $this->actingAs($this->user)
            ->getJson('/api/tasks')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'title', 'description', 'priority', 'status', 'due_date', 'assigned_user']
                ]
            ]);
    }

    public function test_validation_rejects_missing_title(): void
    {
        $this->actingAs($this->admin)
            ->post(route('tasks.store'), [
                'description' => 'No title provided',
                'priority'    => 'high',
                'status'      => 'pending',
                'due_date'    => now()->addDays(5)->format('Y-m-d'),
                'assigned_to' => $this->user->id,
            ])
            ->assertSessionHasErrors('title');
    }
}
