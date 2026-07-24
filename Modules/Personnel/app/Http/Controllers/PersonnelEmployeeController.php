<?php

namespace Modules\Personnel\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Personnel\Models\PersonnelEmployee;

class PersonnelEmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = PersonnelEmployee::with(['creator', 'department', 'position', 'company', 'area'])->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel employees retrieved successfully',
            'data' => $employees,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'emp_code' => 'required|string|max:50|unique:personnel_employees,emp_code',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'photo' => 'nullable|string|max:255',
            'gender' => 'required|string|max:50',
            'birthday' => 'nullable|date',
            'address' => 'nullable|string',
            'hire_date' => 'nullable|date',
            'emp_type' => 'required|string|max:100',
            'status' => 'required|boolean',
            'department_id' => 'nullable|exists:personnel_departments,id',
            'position_id' => 'nullable|exists:personnel_positions,id',
            'company_id' => 'nullable|exists:personnel_companies,id',
            'area_id' => 'nullable|exists:personnel_areas,id',
        ]);

        $validated['created_by'] = $request->user()->id;

        $employee = PersonnelEmployee::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel employee created successfully',
            'data' => $employee->load(['creator', 'department', 'position', 'company', 'area']),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $employee = PersonnelEmployee::with(['creator', 'department', 'position', 'company', 'area'])->find($id);

        if (!$employee) {
            return response()->json([
                'status' => 'error',
                'message' => 'Personnel employee not found',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel employee retrieved successfully',
            'data' => $employee,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $employee = PersonnelEmployee::find($id);

        if (!$employee) {
            return response()->json([
                'status' => 'error',
                'message' => 'Personnel employee not found',
            ], 404);
        }

        $validated = $request->validate([
            'emp_code' => 'sometimes|required|string|max:50|unique:personnel_employees,emp_code,' . $id,
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'photo' => 'nullable|string|max:255',
            'gender' => 'sometimes|required|string|max:50',
            'birthday' => 'nullable|date',
            'address' => 'nullable|string',
            'hire_date' => 'nullable|date',
            'emp_type' => 'sometimes|required|string|max:100',
            'status' => 'sometimes|required|boolean',
            'department_id' => 'nullable|exists:personnel_departments,id',
            'position_id' => 'nullable|exists:personnel_positions,id',
            'company_id' => 'nullable|exists:personnel_companies,id',
            'area_id' => 'nullable|exists:personnel_areas,id',
        ]);

        $employee->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel employee updated successfully',
            'data' => $employee->load(['creator', 'department', 'position', 'company', 'area']),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $employee = PersonnelEmployee::find($id);

        if (!$employee) {
            return response()->json([
                'status' => 'error',
                'message' => 'Personnel employee not found',
            ], 404);
        }

        $employee->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel employee deleted successfully',
        ]);
    }
}
