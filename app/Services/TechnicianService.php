<?php

namespace App\Services;

use App\Models\Technician;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class TechnicianService
{
    public function all(): Collection
    {
        return Technician::query()->orderBy('name')->get();
    }

    public function create(array $attributes): Technician
    {
        return DB::transaction(fn (): Technician => Technician::create($attributes));
    }

    public function delete(Technician $technician): bool
    {
        return DB::transaction(function () use ($technician): bool {
            if ($technician->supportTickets()->exists()) {
                return false;
            }

            return (bool) $technician->delete();
        });
    }
}
