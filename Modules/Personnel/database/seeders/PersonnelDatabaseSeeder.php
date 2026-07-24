<?php

namespace Modules\Personnel\Database\Seeders;

use Illuminate\Database\Seeder;

class PersonnelDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            PersonnelCompanySeeder::class,
            PersonnelAreaSeeder::class,
            PersonnelPositionSeeder::class,
            PersonnelDepartmentSeeder::class,
            PersonnelEmployeeSeeder::class,
            PersonnelDepartmentSeeder::class, // Re-call to assign manager_id now that employees exist
        ]);
    }
}
