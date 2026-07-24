<?php

namespace Modules\Personnel\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Personnel\Models\PersonnelCompany;
use App\Models\User;

class PersonnelCompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        $userId = $user ? $user->id : null;

        PersonnelCompany::updateOrCreate(
            ['company_code' => 'COMP01'],
            [
                'company_name' => 'Default Company',
                'is_default' => true,
                'address' => '123 Enterprise Way',
                'email' => 'info@defaultcompany.com',
                'fax' => '123-456-7890',
                'logo' => 'default_logo.png',
                'phone' => '123-456-7890',
                'website' => 'https://defaultcompany.com',
                'status' => true,
                'create_user_id' => $userId,
            ]
        );
    }
}
