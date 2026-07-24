<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Personnel\Models\PersonnelEmployee;
use Modules\Personnel\Models\PersonnelDepartment;
use Modules\Personnel\Models\PersonnelPosition;
use Modules\Personnel\Models\PersonnelCompany;
use Modules\Personnel\Models\PersonnelArea;

uses(Tests\TestCase::class, RefreshDatabase::class);

it('unauthenticated users cannot access personnel employees', function () {
    $response = $this->getJson('/api/v1/personnel-employees');
    $response->assertStatus(401);
});

it('can list personnel employees', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    $company = PersonnelCompany::create([
        'company_code' => 'COMP01',
        'company_name' => 'Test Company',
        'is_default' => true,
        'create_user_id' => $user->id,
    ]);

    $area = PersonnelArea::create([
        'area_code' => 'AREA01',
        'area_name' => 'Test Area',
        'is_default' => true,
        'company_id' => $company->id,
        'created_user_id' => $user->id,
    ]);

    $department = PersonnelDepartment::create([
        'deptment_code' => 'DEPT_ENG',
        'department_name' => 'Engineering',
        'company_id' => $company->id,
        'created_user_id' => $user->id,
    ]);

    $position = PersonnelPosition::create([
        'position_code' => 'POS_SWE',
        'position_name' => 'Software Engineer',
        'company_id' => $company->id,
        'created_user_id' => $user->id,
    ]);

    PersonnelEmployee::create([
        'emp_code' => 'EMP001',
        'first_name' => 'John',
        'last_name' => 'Doe',
        'photo' => null,
        'gender' => 'Male',
        'birthday' => '1990-01-01',
        'address' => '123 Main St',
        'hire_date' => '2020-01-01',
        'emp_type' => 'Full-time',
        'status' => true,
        'department_id' => $department->id,
        'position_id' => $position->id,
        'company_id' => $company->id,
        'area_id' => $area->id,
        'created_by' => $user->id,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->getJson('/api/v1/personnel-employees');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'status',
            'message',
            'data' => [
                '*' => [
                    'id', 'emp_code', 'first_name', 'last_name', 'photo', 'gender',
                    'birthday', 'address', 'hire_date', 'emp_type', 'status', 'created_by',
                    'department_id', 'position_id', 'company_id', 'area_id', 'created_at', 'updated_at',
                    'creator', 'department', 'position', 'company', 'area'
                ]
            ]
        ])
        ->assertJsonPath('data.0.emp_code', 'EMP001')
        ->assertJsonPath('data.0.department.department_name', 'Engineering')
        ->assertJsonPath('data.0.position.position_name', 'Software Engineer')
        ->assertJsonPath('data.0.company.company_name', 'Test Company')
        ->assertJsonPath('data.0.area.area_name', 'Test Area')
        ->assertJsonPath('data.0.creator.email', 'test@example.com');
});

it('can create a personnel employee', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    $company = PersonnelCompany::create([
        'company_code' => 'COMP01',
        'company_name' => 'Test Company',
        'is_default' => true,
        'create_user_id' => $user->id,
    ]);

    $area = PersonnelArea::create([
        'area_code' => 'AREA01',
        'area_name' => 'Test Area',
        'is_default' => true,
        'company_id' => $company->id,
        'created_user_id' => $user->id,
    ]);

    $department = PersonnelDepartment::create([
        'deptment_code' => 'DEPT_ENG',
        'department_name' => 'Engineering',
        'company_id' => $company->id,
        'created_user_id' => $user->id,
    ]);

    $position = PersonnelPosition::create([
        'position_code' => 'POS_SWE',
        'position_name' => 'Software Engineer',
        'company_id' => $company->id,
        'created_user_id' => $user->id,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->postJson('/api/v1/personnel-employees', [
        'emp_code' => 'EMP002',
        'first_name' => 'Jane',
        'last_name' => 'Smith',
        'photo' => null,
        'gender' => 'Female',
        'birthday' => '1992-05-15',
        'address' => '456 Oak Ave',
        'hire_date' => '2021-06-01',
        'emp_type' => 'Part-time',
        'status' => true,
        'department_id' => $department->id,
        'position_id' => $position->id,
        'company_id' => $company->id,
        'area_id' => $area->id,
    ]);

    $response->assertStatus(201)
        ->assertJsonPath('status', 'success')
        ->assertJsonPath('data.emp_code', 'EMP002')
        ->assertJsonPath('data.department_id', $department->id)
        ->assertJsonPath('data.position_id', $position->id)
        ->assertJsonPath('data.company_id', $company->id)
        ->assertJsonPath('data.area_id', $area->id)
        ->assertJsonPath('data.department.department_name', 'Engineering')
        ->assertJsonPath('data.position.position_name', 'Software Engineer')
        ->assertJsonPath('data.company.company_name', 'Test Company')
        ->assertJsonPath('data.area.area_name', 'Test Area')
        ->assertJsonPath('data.created_by', $user->id)
        ->assertJsonPath('data.creator.email', 'test@example.com');

    $this->assertDatabaseHas('personnel_employees', [
        'emp_code' => 'EMP002',
        'department_id' => $department->id,
        'position_id' => $position->id,
        'company_id' => $company->id,
        'area_id' => $area->id,
        'created_by' => $user->id,
    ]);
});

it('can show a personnel employee', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    $employee = PersonnelEmployee::create([
        'emp_code' => 'EMP001',
        'first_name' => 'John',
        'last_name' => 'Doe',
        'photo' => null,
        'gender' => 'Male',
        'birthday' => '1990-01-01',
        'address' => '123 Main St',
        'hire_date' => '2020-01-01',
        'emp_type' => 'Full-time',
        'status' => true,
        'created_by' => $user->id,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->getJson('/api/v1/personnel-employees/' . $employee->id);

    $response->assertStatus(200)
        ->assertJsonPath('status', 'success')
        ->assertJsonPath('data.emp_code', 'EMP001');
});

it('can update a personnel employee', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    $company = PersonnelCompany::create([
        'company_code' => 'COMP01',
        'company_name' => 'Test Company',
        'is_default' => true,
        'create_user_id' => $user->id,
    ]);

    $area = PersonnelArea::create([
        'area_code' => 'AREA01',
        'area_name' => 'Test Area',
        'is_default' => true,
        'company_id' => $company->id,
        'created_user_id' => $user->id,
    ]);

    $department = PersonnelDepartment::create([
        'deptment_code' => 'DEPT_ENG',
        'department_name' => 'Engineering',
        'company_id' => $company->id,
        'created_user_id' => $user->id,
    ]);

    $position = PersonnelPosition::create([
        'position_code' => 'POS_SWE',
        'position_name' => 'Software Engineer',
        'company_id' => $company->id,
        'created_user_id' => $user->id,
    ]);

    $employee = PersonnelEmployee::create([
        'emp_code' => 'EMP001',
        'first_name' => 'John',
        'last_name' => 'Doe',
        'photo' => null,
        'gender' => 'Male',
        'birthday' => '1990-01-01',
        'address' => '123 Main St',
        'hire_date' => '2020-01-01',
        'emp_type' => 'Full-time',
        'status' => true,
        'created_by' => $user->id,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->putJson('/api/v1/personnel-employees/' . $employee->id, [
        'first_name' => 'John Updated',
        'last_name' => 'Doe Updated',
        'status' => false,
        'department_id' => $department->id,
        'position_id' => $position->id,
        'company_id' => $company->id,
        'area_id' => $area->id,
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('status', 'success')
        ->assertJsonPath('data.first_name', 'John Updated')
        ->assertJsonPath('data.last_name', 'Doe Updated')
        ->assertJsonPath('data.department_id', $department->id)
        ->assertJsonPath('data.position_id', $position->id)
        ->assertJsonPath('data.company_id', $company->id)
        ->assertJsonPath('data.area_id', $area->id)
        ->assertJsonPath('data.status', false);

    $this->assertDatabaseHas('personnel_employees', [
        'id' => $employee->id,
        'first_name' => 'John Updated',
        'last_name' => 'Doe Updated',
        'department_id' => $department->id,
        'position_id' => $position->id,
        'company_id' => $company->id,
        'area_id' => $area->id,
        'status' => false,
    ]);
});

it('can delete a personnel employee', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    $employee = PersonnelEmployee::create([
        'emp_code' => 'EMP001',
        'first_name' => 'John',
        'last_name' => 'Doe',
        'photo' => null,
        'gender' => 'Male',
        'birthday' => '1990-01-01',
        'address' => '123 Main St',
        'hire_date' => '2020-01-01',
        'emp_type' => 'Full-time',
        'status' => true,
        'created_by' => $user->id,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->deleteJson('/api/v1/personnel-employees/' . $employee->id);

    $response->assertStatus(200)
        ->assertJsonPath('status', 'success');

    $this->assertDatabaseMissing('personnel_employees', [
        'id' => $employee->id,
    ]);
});
