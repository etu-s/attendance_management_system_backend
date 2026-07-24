<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Personnel\Models\PersonnelCompany;
use Modules\Personnel\Models\PersonnelArea;

uses(Tests\TestCase::class, RefreshDatabase::class);

it('unauthenticated users cannot access personnel areas', function () {
    $response = $this->getJson('/api/v1/personnel-areas');
    $response->assertStatus(401);
});

it('can list personnel areas', function () {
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

    PersonnelArea::create([
        'area_code' => 'AREA01',
        'area_name' => 'Test Area',
        'is_default' => true,
        'parent_area_id' => null,
        'company_id' => $company->id,
        'device_count' => 5,
        'employee_count' => 10,
        'status' => true,
        'created_user_id' => $user->id,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->getJson('/api/v1/personnel-areas');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'status',
            'message',
            'data' => [
                '*' => [
                    'id', 'area_code', 'area_name', 'is_default', 'parent_area_id', 'company_id', 'device_count', 'employee_count', 'status', 'created_user_id', 'created_at', 'updated_at', 'creator', 'company', 'parent'
                ]
            ]
        ])
        ->assertJsonPath('data.0.area_code', 'AREA01')
        ->assertJsonPath('data.0.company.company_code', 'COMP01')
        ->assertJsonPath('data.0.creator.name', 'Test User');
});

it('can create a personnel area', function () {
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

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->postJson('/api/v1/personnel-areas', [
        'area_code' => 'AREA01',
        'area_name' => 'New Area',
        'is_default' => true,
        'parent_area_id' => null,
        'company_id' => $company->id,
        'device_count' => 2,
        'employee_count' => 4,
        'status' => true,
        'created_user_id' => $user->id,
    ]);

    $response->assertStatus(201)
        ->assertJsonPath('status', 'success')
        ->assertJsonPath('data.area_code', 'AREA01')
        ->assertJsonPath('data.created_user_id', $user->id);

    $this->assertDatabaseHas('personnel_areas', [
        'area_code' => 'AREA01',
        'area_name' => 'New Area',
        'is_default' => true,
        'company_id' => $company->id,
        'created_user_id' => $user->id,
    ]);
});

it('can show a personnel area', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    $area = PersonnelArea::create([
        'area_code' => 'AREA01',
        'area_name' => 'Show Area',
        'is_default' => false,
        'created_user_id' => $user->id,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->getJson('/api/v1/personnel-areas/' . $area->id);

    $response->assertStatus(200)
        ->assertJsonPath('status', 'success')
        ->assertJsonPath('data.area_name', 'Show Area');
});

it('can update a personnel area', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    $area = PersonnelArea::create([
        'area_code' => 'AREA01',
        'area_name' => 'Old Area Name',
        'is_default' => false,
        'created_user_id' => $user->id,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->putJson('/api/v1/personnel-areas/' . $area->id, [
        'area_name' => 'Updated Area Name',
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('status', 'success')
        ->assertJsonPath('data.area_name', 'Updated Area Name');

    $this->assertDatabaseHas('personnel_areas', [
        'id' => $area->id,
        'area_name' => 'Updated Area Name',
    ]);
});

it('can delete a personnel area', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    $area = PersonnelArea::create([
        'area_code' => 'AREA01',
        'area_name' => 'Delete Area',
        'is_default' => false,
        'created_user_id' => $user->id,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->deleteJson('/api/v1/personnel-areas/' . $area->id);

    $response->assertStatus(200)
        ->assertJsonPath('status', 'success');

    $this->assertDatabaseMissing('personnel_areas', [
        'id' => $area->id,
    ]);
});
