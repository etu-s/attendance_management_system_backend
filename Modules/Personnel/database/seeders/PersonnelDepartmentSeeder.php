<?php

namespace Modules\Personnel\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Personnel\Models\PersonnelDepartment;
use Modules\Personnel\Models\PersonnelEmployee;
use Modules\Personnel\Models\PersonnelCompany;
use App\Models\User;

class PersonnelDepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employee = PersonnelEmployee::first();
        $managerId = $employee ? $employee->id : null;

        $company = PersonnelCompany::first();
        $companyId = $company ? $company->id : null;

        $user = User::first();
        $userId = $user ? $user->id : null;

        PersonnelDepartment::updateOrCreate(
            ['deptment_code' => 'DEPT_HR'],
            [
                'department_name' => 'Human Resources',
                'is_default' => true,
                'company_id' => $companyId,
                'parent_department_id' => null,
                'department_manager_id' => $managerId,
                'status' => true,
                'created_user_id' => $userId,
            ]
        );

        PersonnelDepartment::updateOrCreate(
            ['deptment_code' => 'DEPT_ENG'],
            [
                'department_name' => 'Engineering',
                'is_default' => false,
                'company_id' => $companyId,
                'parent_department_id' => null,
                'department_manager_id' => $managerId,
                'status' => true,
                'created_user_id' => $userId,
            ]
        );
    }
}
