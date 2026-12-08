<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class CategoryService
{
    public function all(): Collection
    {
        return Category::query()->withCount('supportTickets')->orderBy('name')->get();
    }

    public function create(array $attributes): Category
    {
        return DB::transaction(fn (): Category => Category::create($attributes));
    }

    public function update(Category $category, array $attributes): Category
    {
        return DB::transaction(function () use ($category, $attributes): Category {
            $category->update($attributes);

            return $category;
        });
    }

    public function delete(Category $category): bool
    {
        return DB::transaction(function () use ($category): bool {
            if ($category->supportTickets()->exists()) {
                return false;
            }

            return (bool) $category->delete();
        });
    }
}
