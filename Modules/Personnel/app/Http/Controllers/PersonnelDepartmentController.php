<?php

namespace Modules\Personnel\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Personnel\Models\PersonnelDepartment;

class PersonnelDepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departments = PersonnelDepartment::with(['manager', 'company', 'parent', 'creator'])->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel departments retrieved successfully',
            'data' => $departments,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'deptment_code' => 'required|string|max:255|unique:personnel_departments,deptment_code',
            'department_name' => 'required|string|max:255',
            'is_default' => 'sometimes|boolean',
            'company_id' => 'nullable|exists:personnel_companies,id',
            'parent_department_id' => 'nullable|exists:personnel_departments,id',
            'department_manager_id' => 'nullable|exists:personnel_employees,id',
            'status' => 'sometimes|boolean',
            'created_user_id' => 'nullable|exists:users,id',
        ]);

        if (!empty($validated['is_default'])) {
            PersonnelDepartment::where('is_default', true)->update(['is_default' => false]);
        }

        $department = PersonnelDepartment::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel department created successfully',
            'data' => $department->load(['manager', 'company', 'parent', 'creator']),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $department = PersonnelDepartment::with(['manager', 'company', 'parent', 'creator', 'children'])->find($id);

        if (!$department) {
            return response()->json([
                'status' => 'error',
                'message' => 'Personnel department not found',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel department retrieved successfully',
            'data' => $department,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $department = PersonnelDepartment::find($id);

        if (!$department) {
            return response()->json([
                'status' => 'error',
                'message' => 'Personnel department not found',
            ], 404);
        }

        $validated = $request->validate([
            'deptment_code' => 'sometimes|required|string|max:255|unique:personnel_departments,deptment_code,' . $id,
            'department_name' => 'sometimes|required|string|max:255',
            'is_default' => 'sometimes|boolean',
            'company_id' => 'nullable|exists:personnel_companies,id',
            'parent_department_id' => 'nullable|exists:personnel_departments,id',
            'department_manager_id' => 'nullable|exists:personnel_employees,id',
            'status' => 'sometimes|boolean',
            'created_user_id' => 'nullable|exists:users,id',
        ]);

        if (isset($validated['is_default']) && $validated['is_default']) {
            PersonnelDepartment::where('id', '!=', $id)->where('is_default', true)->update(['is_default' => false]);
        }

        $department->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel department updated successfully',
            'data' => $department->load(['manager', 'company', 'parent', 'creator']),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $department = PersonnelDepartment::find($id);

        if (!$department) {
            return response()->json([
                'status' => 'error',
                'message' => 'Personnel department not found',
            ], 404);
        }

        $department->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel department deleted successfully',
        ]);
    }
}
