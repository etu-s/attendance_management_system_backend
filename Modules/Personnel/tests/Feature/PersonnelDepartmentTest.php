<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Personnel\Models\PersonnelEmployee;
use Modules\Personnel\Models\PersonnelDepartment;
use Modules\Personnel\Models\PersonnelCompany;

uses(Tests\TestCase::class, RefreshDatabase::class);

it('unauthenticated users cannot access personnel departments', function () {
    $response = $this->getJson('/api/v1/personnel-departments');
    $response->assertStatus(401);
});

it('can list personnel departments', function () {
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

    PersonnelDepartment::create([
        'deptment_code' => 'DEPT_HR',
        'department_name' => 'Human Resources',
        'is_default' => true,
        'company_id' => $company->id,
        'parent_department_id' => null,
        'department_manager_id' => $employee->id,
        'status' => true,
        'created_user_id' => $user->id,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->getJson('/api/v1/personnel-departments');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'status',
            'message',
            'data' => [
                '*' => [
                    'id', 'deptment_code', 'department_name', 'is_default', 'company_id', 'parent_department_id', 'department_manager_id', 'status', 'created_user_id', 'created_at', 'updated_at', 'manager'
                ]
            ]
        ])
        ->assertJsonPath('data.0.department_name', 'Human Resources')
        ->assertJsonPath('data.0.manager.first_name', 'John');
});

it('can create a personnel department', function () {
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
    ])->postJson('/api/v1/personnel-departments', [
        'deptment_code' => 'DEPT_ENG',
        'department_name' => 'Engineering',
        'is_default' => false,
        'company_id' => $company->id,
        'parent_department_id' => null,
        'department_manager_id' => $employee->id,
        'status' => true,
        'created_user_id' => $user->id,
    ]);

    $response->assertStatus(201)
        ->assertJsonPath('status', 'success')
        ->assertJsonPath('data.department_name', 'Engineering')
        ->assertJsonPath('data.department_manager_id', $employee->id);

    $this->assertDatabaseHas('personnel_departments', [
        'deptment_code' => 'DEPT_ENG',
        'department_name' => 'Engineering',
        'department_manager_id' => $employee->id,
    ]);
});

it('can show a personnel department', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    $department = PersonnelDepartment::create([
        'deptment_code' => 'DEPT_ENG',
        'department_name' => 'Engineering',
        'is_default' => false,
        'department_manager_id' => null,
        'created_user_id' => $user->id,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->getJson('/api/v1/personnel-departments/' . $department->id);

    $response->assertStatus(200)
        ->assertJsonPath('status', 'success')
        ->assertJsonPath('data.department_name', 'Engineering');
});

it('can update a personnel department', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    $department = PersonnelDepartment::create([
        'deptment_code' => 'DEPT_ENG',
        'department_name' => 'Engineering',
        'is_default' => false,
        'department_manager_id' => null,
        'created_user_id' => $user->id,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->putJson('/api/v1/personnel-departments/' . $department->id, [
        'department_name' => 'Engineering Updated',
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('status', 'success')
        ->assertJsonPath('data.department_name', 'Engineering Updated');

    $this->assertDatabaseHas('personnel_departments', [
        'id' => $department->id,
        'department_name' => 'Engineering Updated',
    ]);
});

it('can delete a personnel department', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    $department = PersonnelDepartment::create([
        'deptment_code' => 'DEPT_ENG',
        'department_name' => 'Engineering',
        'is_default' => false,
        'department_manager_id' => null,
        'created_user_id' => $user->id,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->deleteJson('/api/v1/personnel-departments/' . $department->id);

    $response->assertStatus(200)
        ->assertJsonPath('status', 'success');

    $this->assertDatabaseMissing('personnel_departments', [
        'id' => $department->id,
    ]);
});
