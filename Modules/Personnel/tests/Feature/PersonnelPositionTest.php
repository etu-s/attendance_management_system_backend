<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Personnel\Models\PersonnelPosition;
use Modules\Personnel\Models\PersonnelCompany;

uses(Tests\TestCase::class, RefreshDatabase::class);

it('unauthenticated users cannot access personnel positions', function () {
    $response = $this->getJson('/api/v1/personnel-positions');
    $response->assertStatus(401);
});

it('can list personnel positions', function () {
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

    PersonnelPosition::create([
        'position_code' => 'POS_SWE',
        'position_name' => 'Software Engineer',
        'is_default' => true,
        'parent_position_id' => null,
        'company_id' => $company->id,
        'status' => true,
        'created_user_id' => $user->id,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->getJson('/api/v1/personnel-positions');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'status',
            'message',
            'data' => [
                '*' => [
                    'id', 'position_code', 'position_name', 'is_default', 'parent_position_id', 'company_id', 'status', 'created_user_id', 'created_at', 'updated_at', 'creator', 'company', 'parent'
                ]
            ]
        ])
        ->assertJsonPath('data.0.position_name', 'Software Engineer')
        ->assertJsonPath('data.0.company.company_code', 'COMP01')
        ->assertJsonPath('data.0.creator.name', 'Test User');
});

it('can create a personnel position', function () {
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
    ])->postJson('/api/v1/personnel-positions', [
        'position_code' => 'POS_QA',
        'position_name' => 'QA Analyst',
        'is_default' => true,
        'parent_position_id' => null,
        'company_id' => $company->id,
        'status' => true,
        'created_user_id' => $user->id,
    ]);

    $response->assertStatus(201)
        ->assertJsonPath('status', 'success')
        ->assertJsonPath('data.position_code', 'POS_QA')
        ->assertJsonPath('data.created_user_id', $user->id);

    $this->assertDatabaseHas('personnel_positions', [
        'position_code' => 'POS_QA',
        'position_name' => 'QA Analyst',
        'is_default' => true,
        'company_id' => $company->id,
        'created_user_id' => $user->id,
    ]);
});

it('can show a personnel position', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    $position = PersonnelPosition::create([
        'position_code' => 'POS_PM',
        'position_name' => 'Project Manager',
        'is_default' => false,
        'created_user_id' => $user->id,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->getJson('/api/v1/personnel-positions/' . $position->id);

    $response->assertStatus(200)
        ->assertJsonPath('status', 'success')
        ->assertJsonPath('data.position_name', 'Project Manager');
});

it('can update a personnel position', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    $position = PersonnelPosition::create([
        'position_code' => 'POS_DES',
        'position_name' => 'Designer',
        'is_default' => false,
        'created_user_id' => $user->id,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->putJson('/api/v1/personnel-positions/' . $position->id, [
        'position_name' => 'Lead Designer',
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('status', 'success')
        ->assertJsonPath('data.position_name', 'Lead Designer');

    $this->assertDatabaseHas('personnel_positions', [
        'id' => $position->id,
        'position_name' => 'Lead Designer',
    ]);
});

it('can delete a personnel position', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    $position = PersonnelPosition::create([
        'position_code' => 'POS_DEV',
        'position_name' => 'DevOps Engineer',
        'is_default' => false,
        'created_user_id' => $user->id,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->deleteJson('/api/v1/personnel-positions/' . $position->id);

    $response->assertStatus(200)
        ->assertJsonPath('status', 'success');

    $this->assertDatabaseMissing('personnel_positions', [
        'id' => $position->id,
    ]);
});
