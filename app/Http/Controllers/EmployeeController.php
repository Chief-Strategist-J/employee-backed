<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\JsonResponse;

class EmployeeController extends Controller
{
    public function index(): JsonResponse
    {
        $employees = Employee::query()
            ->orderBy('name')
            ->get()
            ->map(function (Employee $employee) {
                return [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'email' => $employee->email,
                    'designation' => $employee->designation,
                    'join_date' => optional($employee->join_date)->toDateString(),
                    'is_active' => $employee->is_active,
                    'is_flagged' => $employee->is_flagged,
                ];
            });

        return response()->json([
            'data' => $employees,
        ]);
    }
}
