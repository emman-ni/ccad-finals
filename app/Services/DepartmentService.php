<?php

namespace App\Services;

use App\Models\Department;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class DepartmentService
{
    public function all(): Collection
    {
        return Department::query()->orderBy('name')->get();
    }

    public function create(array $attributes): Department
    {
        return DB::transaction(fn (): Department => Department::create($attributes));
    }

    public function delete(Department $department): bool
    {
        return DB::transaction(function () use ($department): bool {
            if ($department->employees()->exists()) {
                return false;
            }

            return (bool) $department->delete();
        });
    }
}
