<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTechnicianRequest;
use App\Models\Technician;
use App\Services\TechnicianService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TechnicianController extends Controller
{
    public function __construct(private readonly TechnicianService $technicianService) {}

    public function index(): JsonResponse
    {
        return response()->json($this->technicianService->all());
    }

    public function store(StoreTechnicianRequest $request): JsonResponse|RedirectResponse
    {
        $technician = $this->technicianService->create($request->validated());

        if ($request->header('X-Inertia')) {
            return redirect()->route('dashboard');
        }

        return response()->json($technician, 201);
    }

    public function destroy(Request $request, Technician $technician): JsonResponse|RedirectResponse
    {
        if (! $this->technicianService->delete($technician)) {
            $message = 'Technicians assigned to support tickets cannot be deleted.';

            if ($request->header('X-Inertia')) {
                return back()->withErrors(['technician' => $message]);
            }

            return response()->json(['message' => $message], 409);
        }

        if ($request->header('X-Inertia')) {
            return redirect()->route('dashboard');
        }

        return response()->json(status: 204);
    }
}
