<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Department;
use App\Models\Employee;
use App\Models\SupportTicket;
use App\Models\Technician;

class DashboardService
{
    public function data(): array
    {
        $allTickets = SupportTicket::query()
            ->with(['employee.department', 'technician', 'category'])
            ->latest()
            ->get()
            ->map(fn (SupportTicket $ticket) => [
                'id' => $ticket->id,
                'employeeId' => $ticket->employee_id,
                'categoryId' => $ticket->category_id,
                'technicianId' => $ticket->technician_id,
                'category' => $ticket->category?->name ?? 'Uncategorized',
                'employee' => $ticket->employee?->name ?? 'Unknown employee',
                'department' => $ticket->employee?->department?->name,
                'technician' => $ticket->technician?->name,
                'description' => $ticket->ticket_description,
                'resolutionNotes' => $ticket->resolution_notes,
                'priority' => $ticket->priority_level,
                'status' => $ticket->ticket_status,
                'createdAt' => $ticket->created_at?->format('M j, Y h:i A'),
                'resolvedAt' => $ticket->resolved_at?->format('M j, Y h:i A'),
            ]);

        return [
            'ticketStats' => [
                'total' => SupportTicket::count(),
                'open' => SupportTicket::where('ticket_status', 'Open')->count(),
                'inProgress' => SupportTicket::where('ticket_status', 'In Progress')->count(),
                'resolved' => SupportTicket::where('ticket_status', 'Resolved')->count(),
                'closed' => SupportTicket::where('ticket_status', 'Closed')->count(),
                'highPriority' => SupportTicket::where('priority_level', 'High')->count(),
            ],
            'recentTickets' => $allTickets->take(5)->values(),
            'allTickets' => $allTickets,
            'employees' => Employee::query()
                ->with('department:id,name')
                ->orderBy('name')
                ->get(['id', 'name', 'department_id'])
                ->map(fn (Employee $employee) => [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'departmentId' => $employee->department_id,
                    'department' => $employee->department?->name,
                ]),
            'departments' => Department::query()
                ->withCount('employees')
                ->orderBy('name')
                ->get(['id', 'name']),
            'categories' => Category::query()
                ->withCount('supportTickets')
                ->orderBy('name')
                ->get(['id', 'name', 'description']),
            'technicians' => Technician::query()
                ->withCount('supportTickets')
                ->orderBy('name')
                ->get(['id', 'name']),
        ];
    }
}
