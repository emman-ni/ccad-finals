<?php

namespace App\Services;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class EmployeeService
{
    public function all(): Collection
    {
        return Employee::with('department')->get();
    }

    public function create(array $attributes): Employee
    {
        return DB::transaction(fn (): Employee => Employee::create($attributes));
    }

    public function find(Employee $employee): Employee
    {
        return $employee->load('department');
    }

    public function update(Employee $employee, array $attributes): Employee
    {
        return DB::transaction(function () use ($employee, $attributes): Employee {
            $employee->update($attributes);

            return $employee->load('department');
        });
    }

    public function delete(Employee $employee): bool
    {
        return DB::transaction(function () use ($employee): bool {
            if ($employee->supportTickets()->exists()) {
                return false;
            }

            return (bool) $employee->delete();
        });
    }
}
