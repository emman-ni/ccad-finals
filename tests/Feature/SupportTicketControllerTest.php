<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Department;
use App\Models\Employee;
use App\Models\SupportTicket;
use App\Models\Technician;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SupportTicketControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_be_created_through_the_controller(): void
    {
        $this->actingAs(User::factory()->create());
        $department = Department::create(['name' => 'IT']);

        $this->postJson('/employees', [
            'name' => 'Alex Employee',
            'department_id' => $department->id,
        ])
            ->assertCreated()
            ->assertJsonPath('name', 'Alex Employee')
            ->assertJsonPath('department.name', 'IT');
    }

    public function test_employee_can_be_created_from_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create());
        $department = Department::create(['name' => 'IT']);

        $this->post('/employees', [
            'name' => 'Jordan Employee',
            'department_id' => $department->id,
        ], ['X-Inertia' => 'true'])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('employees', [
            'name' => 'Jordan Employee',
            'department_id' => $department->id,
        ]);
    }

    public function test_department_can_be_created_from_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/departments', [
            'name' => 'Testing Operations',
        ], ['X-Inertia' => 'true'])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('departments', [
            'name' => 'Testing Operations',
        ]);

        $this->get('/dashboard')->assertInertia(fn (Assert $page) => $page
            ->where('departments', fn ($departments) => $departments->contains('name', 'Testing Operations')));
    }

    public function test_department_name_must_be_unique(): void
    {
        $this->actingAs(User::factory()->create());
        Department::create(['name' => 'Human Resources']);

        $this->postJson('/departments', [
            'name' => 'Human Resources',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');
    }

    public function test_unassigned_department_can_be_deleted(): void
    {
        $this->actingAs(User::factory()->create());
        $department = Department::create(['name' => 'Temporary Department']);

        $this->deleteJson("/departments/{$department->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('departments', ['id' => $department->id]);
    }

    public function test_department_assigned_to_an_employee_cannot_be_deleted(): void
    {
        $this->actingAs(User::factory()->create());
        $department = Department::create(['name' => 'IT']);
        Employee::create([
            'name' => 'Alex Employee',
            'department_id' => $department->id,
        ]);

        $this->deleteJson("/departments/{$department->id}")
            ->assertStatus(409)
            ->assertJsonPath('message', 'Departments assigned to employees cannot be deleted.');

        $this->assertDatabaseHas('departments', ['id' => $department->id]);
    }

    public function test_category_can_be_created_from_the_dashboard_with_a_description(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/categories', [
            'name' => 'Network',
            'description' => 'Wi-Fi and wired connectivity help.',
        ], ['X-Inertia' => 'true'])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('categories', [
            'name' => 'Network',
            'description' => 'Wi-Fi and wired connectivity help.',
        ]);
    }

    public function test_category_can_be_updated_with_a_unique_name_and_description(): void
    {
        $this->actingAs(User::factory()->create());
        $category = Category::create(['name' => 'Network']);

        $this->patchJson("/categories/{$category->id}", [
            'name' => 'Network Support',
            'description' => 'Connectivity and wireless support.',
        ])
            ->assertOk()
            ->assertJsonPath('name', 'Network Support')
            ->assertJsonPath('description', 'Connectivity and wireless support.');
    }

    public function test_category_used_by_a_ticket_cannot_be_deleted(): void
    {
        $this->actingAs(User::factory()->create());
        $department = Department::create(['name' => 'IT']);
        $employee = Employee::create([
            'name' => 'Alex Employee',
            'department_id' => $department->id,
        ]);
        $category = Category::create(['name' => 'Network']);
        SupportTicket::create([
            'employee_id' => $employee->id,
            'category_id' => $category->id,
            'priority_level' => 'Medium',
            'ticket_description' => 'Cannot connect to Wi-Fi',
            'ticket_status' => 'Open',
        ]);

        $this->deleteJson("/categories/{$category->id}")
            ->assertStatus(409)
            ->assertJsonPath('message', 'Categories used by support tickets cannot be deleted.');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_unused_category_can_be_deleted(): void
    {
        $this->actingAs(User::factory()->create());
        $category = Category::create(['name' => 'Temporary category']);

        $this->deleteJson("/categories/{$category->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_employee_with_tickets_cannot_be_deleted(): void
    {
        $this->actingAs(User::factory()->create());
        $department = Department::create(['name' => 'IT']);
        $employee = Employee::create([
            'name' => 'Alex Employee',
            'department_id' => $department->id,
        ]);
        $category = Category::create(['name' => 'Network']);
        SupportTicket::create([
            'employee_id' => $employee->id,
            'category_id' => $category->id,
            'priority_level' => 'Medium',
            'ticket_description' => 'Cannot connect to Wi-Fi',
            'ticket_status' => 'Open',
        ]);

        $this->deleteJson("/employees/{$employee->id}")
            ->assertStatus(409)
            ->assertJsonPath('message', 'Employees with support tickets cannot be deleted.');

        $this->assertDatabaseHas('employees', ['id' => $employee->id]);
    }

    public function test_technician_with_assigned_tickets_cannot_be_deleted(): void
    {
        $this->actingAs(User::factory()->create());
        $department = Department::create(['name' => 'IT']);
        $employee = Employee::create([
            'name' => 'Alex Employee',
            'department_id' => $department->id,
        ]);
        $category = Category::create(['name' => 'Network']);
        $technician = Technician::create(['name' => 'Sam Technician']);
        SupportTicket::create([
            'employee_id' => $employee->id,
            'technician_id' => $technician->id,
            'category_id' => $category->id,
            'priority_level' => 'Medium',
            'ticket_description' => 'Cannot connect to Wi-Fi',
            'ticket_status' => 'Open',
        ]);

        $this->deleteJson("/technicians/{$technician->id}")
            ->assertStatus(409)
            ->assertJsonPath('message', 'Technicians assigned to support tickets cannot be deleted.');

        $this->assertDatabaseHas('technicians', ['id' => $technician->id]);
    }

    public function test_technician_can_be_created_from_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/technicians', [
            'name' => 'Morgan Technician',
        ], ['X-Inertia' => 'true'])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('technicians', [
            'name' => 'Morgan Technician',
        ]);

        $this->get('/dashboard')->assertInertia(fn (Assert $page) => $page
            ->has('technicians', 1));
    }

    public function test_ticket_controller_applies_text_and_resolution_rules(): void
    {
        $this->actingAs(User::factory()->create());
        $department = Department::create(['name' => 'IT']);
        $employee = Employee::create([
            'name' => 'Alex Employee',
            'department_id' => $department->id,
        ]);
        $category = Category::create(['name' => 'Access']);

        $ticketResponse = $this->postJson('/support-tickets', [
            'employee_id' => $employee->id,
            'category_id' => $category->id,
            'priority_level' => 'Normal',
            'ticket_description' => '<p>Cannot <b>login</b></p>',
            'ticket_status' => 'Open',
        ])->assertCreated()
            ->assertJsonPath('ticket_description', 'Cannot login');

        $ticketId = $ticketResponse->json('id');

        $this->patchJson("/support-tickets/{$ticketId}", [
            'ticket_status' => SupportTicket::STATUS_RESOLVED,
            'resolution_notes' => '<em>Password reset</em>',
        ])
            ->assertOk()
            ->assertJsonPath('resolution_notes', 'Password reset')
            ->assertJsonPath('ticket_status', SupportTicket::STATUS_RESOLVED)
            ->assertJsonStructure(['resolved_at']);
    }

    public function test_ticket_can_be_created_from_the_inertia_dashboard(): void
    {
        $this->actingAs(User::factory()->create());
        $department = Department::create(['name' => 'IT']);
        $employee = Employee::create([
            'name' => 'Alex Employee',
            'department_id' => $department->id,
        ]);
        $category = Category::create(['name' => 'Access']);

        $this->from('/dashboard')->post('/support-tickets', [
            'employee_id' => $employee->id,
            'category_id' => $category->id,
            'priority_level' => 'High',
            'ticket_description' => '<p>Cannot <b>login</b></p>',
            'ticket_status' => 'Open',
        ], ['X-Inertia' => 'true'])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('support_tickets', [
            'employee_id' => $employee->id,
            'category_id' => $category->id,
            'priority_level' => 'High',
            'ticket_description' => 'Cannot login',
            'ticket_status' => 'Open',
        ]);
    }

    public function test_dashboard_supplies_ticket_form_choices_and_ticket_records(): void
    {
        $this->actingAs(User::factory()->create());
        $department = Department::create(['name' => 'IT']);
        $employee = Employee::create([
            'name' => 'Alex Employee',
            'department_id' => $department->id,
        ]);
        $category = Category::create(['name' => 'Access']);
        Technician::create(['name' => 'Sam Technician']);
        SupportTicket::create([
            'employee_id' => $employee->id,
            'category_id' => $category->id,
            'priority_level' => 'Medium',
            'ticket_description' => 'Cannot sign in',
            'ticket_status' => 'Open',
        ]);

        $this->get('/dashboard')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('dashboard')
            ->where('employees', fn ($employees) => $employees->contains('name', 'Alex Employee'))
            ->where('departments', fn ($departments) => $departments->contains('name', 'IT'))
            ->where('categories', fn ($categories) => $categories->contains('name', 'Access'))
            ->has('technicians', 1)
            ->has('allTickets', 1)
            ->has('recentTickets', 1)
            ->where('allTickets.0.department', 'IT')
            ->where('allTickets.0.resolvedAt', null));
    }

    public function test_dashboard_counts_tickets_by_each_status(): void
    {
        $this->actingAs(User::factory()->create());
        $department = Department::create(['name' => 'IT']);
        $employee = Employee::create([
            'name' => 'Alex Employee',
            'department_id' => $department->id,
        ]);
        $category = Category::create(['name' => 'Access']);

        foreach (['Open', 'In Progress', 'Resolved', 'Closed'] as $status) {
            SupportTicket::create([
                'employee_id' => $employee->id,
                'category_id' => $category->id,
                'priority_level' => 'Medium',
                'ticket_description' => "{$status} ticket",
                'ticket_status' => $status,
            ]);
        }

        $this->get('/dashboard')->assertInertia(fn (Assert $page) => $page
            ->where('ticketStats.open', 1)
            ->where('ticketStats.inProgress', 1)
            ->where('ticketStats.resolved', 1)
            ->where('ticketStats.closed', 1));
    }

    public function test_ticket_can_be_resolved_from_the_dashboard_and_updates_the_counts(): void
    {
        $this->actingAs(User::factory()->create());
        $department = Department::create(['name' => 'IT']);
        $employee = Employee::create([
            'name' => 'Alex Employee',
            'department_id' => $department->id,
        ]);
        $category = Category::create(['name' => 'Access']);
        $ticket = SupportTicket::create([
            'employee_id' => $employee->id,
            'category_id' => $category->id,
            'priority_level' => 'Medium',
            'ticket_description' => 'Cannot sign in',
            'ticket_status' => 'Open',
        ]);

        $this->patch("/support-tickets/{$ticket->id}", [
            'priority_level' => 'High',
            'ticket_status' => SupportTicket::STATUS_RESOLVED,
            'resolution_notes' => '<p>Access restored</p>',
        ], ['X-Inertia' => 'true'])
            ->assertRedirect(route('dashboard'));

        $ticket->refresh();
        $this->assertSame('High', $ticket->priority_level);
        $this->assertSame(SupportTicket::STATUS_RESOLVED, $ticket->ticket_status);
        $this->assertSame('Access restored', $ticket->resolution_notes);
        $this->assertNotNull($ticket->resolved_at);

        $this->get('/dashboard')->assertInertia(fn (Assert $page) => $page
            ->where('ticketStats.resolved', 1)
            ->where('ticketStats.highPriority', 1));
    }

    public function test_controller_rejects_edits_to_closed_tickets(): void
    {
        $this->actingAs(User::factory()->create());
        $department = Department::create(['name' => 'IT']);
        $employee = Employee::create([
            'name' => 'Alex Employee',
            'department_id' => $department->id,
        ]);
        $category = Category::create(['name' => 'Access']);
        $ticket = SupportTicket::create([
            'employee_id' => $employee->id,
            'category_id' => $category->id,
            'priority_level' => 'Normal',
            'ticket_description' => 'Cannot sign in',
            'ticket_status' => SupportTicket::STATUS_CLOSED,
        ]);

        $this->patchJson("/support-tickets/{$ticket->id}", [
            'priority_level' => 'Urgent',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('ticket_status');
    }
}
