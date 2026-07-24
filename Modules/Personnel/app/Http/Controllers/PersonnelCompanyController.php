<?php

namespace Modules\Personnel\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Personnel\Models\PersonnelCompany;

class PersonnelCompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $companies = PersonnelCompany::with('creator')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel companies retrieved successfully',
            'data' => $companies,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_code' => 'required|string|max:255|unique:personnel_companies,company_code',
            'company_name' => 'required|string|max:255',
            'is_default' => 'sometimes|boolean',
            'address' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'fax' => 'nullable|string|max:255',
            'logo' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'status' => 'sometimes|boolean',
            'create_user_id' => 'nullable|exists:users,id',
        ]);

        if (!empty($validated['is_default'])) {
            PersonnelCompany::where('is_default', true)->update(['is_default' => false]);
        }

        $company = PersonnelCompany::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel company created successfully',
            'data' => $company->load('creator'),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $company = PersonnelCompany::with('creator')->find($id);

        if (!$company) {
            return response()->json([
                'status' => 'error',
                'message' => 'Personnel company not found',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel company retrieved successfully',
            'data' => $company,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $company = PersonnelCompany::find($id);

        if (!$company) {
            return response()->json([
                'status' => 'error',
                'message' => 'Personnel company not found',
            ], 404);
        }

        $validated = $request->validate([
            'company_code' => 'sometimes|required|string|max:255|unique:personnel_companies,company_code,' . $id,
            'company_name' => 'sometimes|required|string|max:255',
            'is_default' => 'sometimes|boolean',
            'address' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'fax' => 'nullable|string|max:255',
            'logo' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'status' => 'sometimes|boolean',
            'create_user_id' => 'nullable|exists:users,id',
        ]);

        if (isset($validated['is_default']) && $validated['is_default']) {
            PersonnelCompany::where('id', '!=', $id)->where('is_default', true)->update(['is_default' => false]);
        }

        $company->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel company updated successfully',
            'data' => $company->load('creator'),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $company = PersonnelCompany::find($id);

        if (!$company) {
            return response()->json([
                'status' => 'error',
                'message' => 'Personnel company not found',
            ], 404);
        }

        $company->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Personnel company deleted successfully',
        ]);
    }
}
