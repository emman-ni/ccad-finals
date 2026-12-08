<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDepartmentRequest;
use App\Models\Department;
use App\Services\DepartmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function __construct(private readonly DepartmentService $departmentService) {}

    public function index(): JsonResponse
    {
        return response()->json($this->departmentService->all());
    }

    public function store(StoreDepartmentRequest $request): JsonResponse|RedirectResponse
    {
        $department = $this->departmentService->create($request->validated());

        if ($request->header('X-Inertia')) {
            return redirect()->route('dashboard');
        }

        return response()->json($department, 201);
    }

    public function destroy(Request $request, Department $department): JsonResponse|RedirectResponse
    {
        if (! $this->departmentService->delete($department)) {
            $message = 'Departments assigned to employees cannot be deleted.';

            if ($request->header('X-Inertia')) {
                return back()->withErrors(['department' => $message]);
            }

            return response()->json(['message' => $message], 409);
        }

        if ($request->header('X-Inertia')) {
            return redirect()->route('dashboard');
        }

        return response()->json(status: 204);
    }
}
