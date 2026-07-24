<?php

namespace Modules\Personnel\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Personnel\Models\PersonnelPosition;
use Modules\Personnel\Models\PersonnelCompany;
use App\Models\User;

class PersonnelPositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        $userId = $user ? $user->id : null;

        $company = PersonnelCompany::first();
        $companyId = $company ? $company->id : null;

        PersonnelPosition::updateOrCreate(
            ['position_code' => 'POS_SWE'],
            [
                'position_name' => 'Software Engineer',
                'is_default' => true,
                'parent_position_id' => null,
                'company_id' => $companyId,
                'status' => true,
                'created_user_id' => $userId,
            ]
        );

        PersonnelPosition::updateOrCreate(
            ['position_code' => 'POS_HRM'],
            [
                'position_name' => 'HR Manager',
                'is_default' => false,
                'parent_position_id' => null,
                'company_id' => $companyId,
                'status' => true,
                'created_user_id' => $userId,
            ]
        );
    }
}
