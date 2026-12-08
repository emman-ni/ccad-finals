<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Services\EmployeeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function __construct(private readonly EmployeeService $employeeService) {}

    public function index(): JsonResponse
    {
        return response()->json($this->employeeService->all());
    }

    public function store(StoreEmployeeRequest $request): JsonResponse|RedirectResponse
    {
        $employee = $this->employeeService->create($request->validated());

        if ($request->header('X-Inertia')) {
            return redirect()->route('dashboard');
        }

        return response()->json($employee->load('department'), 201);
    }

    public function show(Employee $employee): JsonResponse
    {
        return response()->json($this->employeeService->find($employee));
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee): JsonResponse
    {
        return response()->json($this->employeeService->update($employee, $request->validated()));
    }

    public function destroy(Request $request, Employee $employee): JsonResponse|RedirectResponse
    {
        if (! $this->employeeService->delete($employee)) {
            $message = 'Employees with support tickets cannot be deleted.';

            if ($request->header('X-Inertia')) {
                return back()->withErrors(['employee' => $message]);
            }

            return response()->json(['message' => $message], 409);
        }

        if ($request->header('X-Inertia')) {
            return redirect()->route('dashboard');
        }

        return response()->json(status: 204);
    }
}
