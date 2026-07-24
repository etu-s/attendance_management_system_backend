<?php

namespace Modules\Personnel\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Personnel\Models\PersonnelArea;

class PersonnelAreaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $areas = PersonnelArea::with(['creator', 'company', 'parent'])->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel areas retrieved successfully',
            'data' => $areas,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'area_code' => 'required|string|max:255|unique:personnel_areas,area_code',
            'area_name' => 'required|string|max:255',
            'is_default' => 'sometimes|boolean',
            'parent_area_id' => 'nullable|exists:personnel_areas,id',
            'company_id' => 'nullable|exists:personnel_companies,id',
            'device_count' => 'sometimes|integer|min:0',
            'employee_count' => 'sometimes|integer|min:0',
            'status' => 'sometimes|boolean',
            'created_user_id' => 'nullable|exists:users,id',
        ]);

        if (!empty($validated['is_default'])) {
            PersonnelArea::where('is_default', true)->update(['is_default' => false]);
        }

        $area = PersonnelArea::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel area created successfully',
            'data' => $area->load(['creator', 'company', 'parent']),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $area = PersonnelArea::with(['creator', 'company', 'parent', 'children'])->find($id);

        if (!$area) {
            return response()->json([
                'status' => 'error',
                'message' => 'Personnel area not found',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel area retrieved successfully',
            'data' => $area,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $area = PersonnelArea::find($id);

        if (!$area) {
            return response()->json([
                'status' => 'error',
                'message' => 'Personnel area not found',
            ], 404);
        }

        $validated = $request->validate([
            'area_code' => 'sometimes|required|string|max:255|unique:personnel_areas,area_code,' . $id,
            'area_name' => 'sometimes|required|string|max:255',
            'is_default' => 'sometimes|boolean',
            'parent_area_id' => 'nullable|exists:personnel_areas,id',
            'company_id' => 'nullable|exists:personnel_companies,id',
            'device_count' => 'sometimes|integer|min:0',
            'employee_count' => 'sometimes|integer|min:0',
            'status' => 'sometimes|boolean',
            'created_user_id' => 'nullable|exists:users,id',
        ]);

        if (isset($validated['is_default']) && $validated['is_default']) {
            PersonnelArea::where('id', '!=', $id)->where('is_default', true)->update(['is_default' => false]);
        }

        $area->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel area updated successfully',
            'data' => $area->load(['creator', 'company', 'parent']),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $area = PersonnelArea::find($id);

        if (!$area) {
            return response()->json([
                'status' => 'error',
                'message' => 'Personnel area not found',
            ], 404);
        }

        $area->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel area deleted successfully',
        ]);
    }
}
