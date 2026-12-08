<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct(private readonly CategoryService $categoryService) {}

    public function index(): JsonResponse
    {
        return response()->json($this->categoryService->all());
    }

    public function store(StoreCategoryRequest $request): JsonResponse|RedirectResponse
    {
        $category = $this->categoryService->create($request->validated());

        if ($request->header('X-Inertia')) {
            return redirect()->route('dashboard');
        }

        return response()->json($category, 201);
    }

    public function update(UpdateCategoryRequest $request, Category $category): JsonResponse|RedirectResponse
    {
        $category = $this->categoryService->update($category, $request->validated());

        if ($request->header('X-Inertia')) {
            return redirect()->route('dashboard');
        }

        return response()->json($category);
    }

    public function destroy(Request $request, Category $category): JsonResponse|RedirectResponse
    {
        if (! $this->categoryService->delete($category)) {
            $message = 'Categories used by support tickets cannot be deleted.';

            if ($request->header('X-Inertia')) {
                return back()->withErrors(['category' => $message]);
            }

            return response()->json(['message' => $message], 409);
        }

        if ($request->header('X-Inertia')) {
            return redirect()->route('dashboard');
        }

        return response()->json(status: 204);
    }
}
