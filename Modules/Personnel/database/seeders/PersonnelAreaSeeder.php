<?php

namespace Modules\Personnel\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Personnel\Models\PersonnelArea;
use Modules\Personnel\Models\PersonnelCompany;
use App\Models\User;

class PersonnelAreaSeeder extends Seeder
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

        PersonnelArea::updateOrCreate(
            ['area_code' => 'AREA01'],
            [
                'area_name' => 'Default Area',
                'is_default' => true,
                'parent_area_id' => null,
                'company_id' => $companyId,
                'device_count' => 0,
                'employee_count' => 0,
                'status' => true,
                'created_user_id' => $userId,
            ]
        );
    }
}
