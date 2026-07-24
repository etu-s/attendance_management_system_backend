<?php

namespace Modules\Personnel\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Personnel\Models\PersonnelPosition;

class PersonnelPositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $positions = PersonnelPosition::with(['parent', 'company', 'creator'])->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel positions retrieved successfully',
            'data' => $positions,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'position_code' => 'required|string|max:255|unique:personnel_positions,position_code',
            'position_name' => 'required|string|max:255',
            'is_default' => 'sometimes|boolean',
            'parent_position_id' => 'nullable|exists:personnel_positions,id',
            'company_id' => 'nullable|exists:personnel_companies,id',
            'status' => 'sometimes|boolean',
            'created_user_id' => 'nullable|exists:users,id',
        ]);

        if (!empty($validated['is_default'])) {
            PersonnelPosition::where('is_default', true)->update(['is_default' => false]);
        }

        $position = PersonnelPosition::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel position created successfully',
            'data' => $position->load(['parent', 'company', 'creator']),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $position = PersonnelPosition::with(['parent', 'company', 'creator', 'children'])->find($id);

        if (!$position) {
            return response()->json([
                'status' => 'error',
                'message' => 'Personnel position not found',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel position retrieved successfully',
            'data' => $position,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $position = PersonnelPosition::find($id);

        if (!$position) {
            return response()->json([
                'status' => 'error',
                'message' => 'Personnel position not found',
            ], 404);
        }

        $validated = $request->validate([
            'position_code' => 'sometimes|required|string|max:255|unique:personnel_positions,position_code,' . $id,
            'position_name' => 'sometimes|required|string|max:255',
            'is_default' => 'sometimes|boolean',
            'parent_position_id' => 'nullable|exists:personnel_positions,id',
            'company_id' => 'nullable|exists:personnel_companies,id',
            'status' => 'sometimes|boolean',
            'created_user_id' => 'nullable|exists:users,id',
        ]);

        if (isset($validated['is_default']) && $validated['is_default']) {
            PersonnelPosition::where('id', '!=', $id)->where('is_default', true)->update(['is_default' => false]);
        }

        $position->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel position updated successfully',
            'data' => $position->load(['parent', 'company', 'creator']),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $position = PersonnelPosition::find($id);

        if (!$position) {
            return response()->json([
                'status' => 'error',
                'message' => 'Personnel position not found',
            ], 404);
        }

        $position->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel position deleted successfully',
        ]);
    }
}
