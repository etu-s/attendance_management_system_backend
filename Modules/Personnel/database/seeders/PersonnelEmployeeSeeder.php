<?php

namespace Modules\Personnel\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Personnel\Models\PersonnelEmployee;
use App\Models\User;
use Modules\Personnel\Models\PersonnelDepartment;
use Modules\Personnel\Models\PersonnelPosition;
use Modules\Personnel\Models\PersonnelCompany;
use Modules\Personnel\Models\PersonnelArea;

class PersonnelEmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        $userId = $user ? $user->id : null;

        $department = PersonnelDepartment::first();
        $departmentId = $department ? $department->id : null;

        $position = PersonnelPosition::first();
        $positionId = $position ? $position->id : null;

        $company = PersonnelCompany::first();
        $companyId = $company ? $company->id : null;

        $area = PersonnelArea::first();
        $areaId = $area ? $area->id : null;

        PersonnelEmployee::updateOrCreate(
            ['emp_code' => 'EMP001'],
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'photo' => null,
                'gender' => 'Male',
                'birthday' => '1990-01-01',
                'address' => '123 Main St',
                'hire_date' => '2020-01-01',
                'emp_type' => 'Full-time',
                'status' => true,
                'department_id' => $departmentId,
                'position_id' => $positionId,
                'company_id' => $companyId,
                'area_id' => $areaId,
                'created_by' => $userId,
            ]
        );

        PersonnelEmployee::updateOrCreate(
            ['emp_code' => 'EMP002'],
            [
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'photo' => null,
                'gender' => 'Female',
                'birthday' => '1992-05-15',
                'address' => '456 Oak Ave',
                'hire_date' => '2021-06-01',
                'emp_type' => 'Part-time',
                'status' => true,
                'department_id' => $departmentId,
                'position_id' => $positionId,
                'company_id' => $companyId,
                'area_id' => $areaId,
                'created_by' => $userId,
            ]
        );
    }
}
