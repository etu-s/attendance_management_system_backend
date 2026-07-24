<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Personnel\Models\PersonnelCompany;

uses(Tests\TestCase::class, RefreshDatabase::class);

it('unauthenticated users cannot access personnel companies', function () {
    $response = $this->getJson('/api/v1/personnel-companies');
    $response->assertStatus(401);
});

it('can list personnel companies', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    PersonnelCompany::create([
        'company_code' => 'COMP01',
        'company_name' => 'Test Company',
        'is_default' => true,
        'address' => '123 Test St',
        'email' => 'test@company.com',
        'fax' => '111-222-3333',
        'logo' => 'logo.png',
        'phone' => '111-222-3333',
        'website' => 'https://company.com',
        'status' => true,
        'create_user_id' => $user->id,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->getJson('/api/v1/personnel-companies');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'status',
            'message',
            'data' => [
                '*' => [
                    'id', 'company_code', 'company_name', 'is_default', 'address', 'email', 'fax', 'logo', 'phone', 'website', 'status', 'create_user_id', 'created_at', 'updated_at', 'creator'
                ]
            ]
        ])
        ->assertJsonPath('data.0.company_code', 'COMP01')
        ->assertJsonPath('data.0.creator.name', 'Test User');
});

it('can create a personnel company', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->postJson('/api/v1/personnel-companies', [
        'company_code' => 'COMP01',
        'company_name' => 'New Company',
        'is_default' => true,
        'address' => '123 New Road',
        'email' => 'info@newcompany.com',
        'fax' => '123-123-1234',
        'logo' => 'new_logo.png',
        'phone' => '123-123-1234',
        'website' => 'https://newcompany.com',
        'status' => true,
        'create_user_id' => $user->id,
    ]);

    $response->assertStatus(201)
        ->assertJsonPath('status', 'success')
        ->assertJsonPath('data.company_code', 'COMP01')
        ->assertJsonPath('data.create_user_id', $user->id);

    $this->assertDatabaseHas('personnel_companies', [
        'company_code' => 'COMP01',
        'company_name' => 'New Company',
        'is_default' => true,
        'create_user_id' => $user->id,
    ]);
});

it('can show a personnel company', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    $company = PersonnelCompany::create([
        'company_code' => 'COMP01',
        'company_name' => 'Show Company',
        'is_default' => false,
        'create_user_id' => $user->id,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->getJson('/api/v1/personnel-companies/' . $company->id);

    $response->assertStatus(200)
        ->assertJsonPath('status', 'success')
        ->assertJsonPath('data.company_name', 'Show Company');
});

it('can update a personnel company', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    $company = PersonnelCompany::create([
        'company_code' => 'COMP01',
        'company_name' => 'Old Company Name',
        'is_default' => false,
        'create_user_id' => $user->id,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->putJson('/api/v1/personnel-companies/' . $company->id, [
        'company_name' => 'Updated Company Name',
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('status', 'success')
        ->assertJsonPath('data.company_name', 'Updated Company Name');

    $this->assertDatabaseHas('personnel_companies', [
        'id' => $company->id,
        'company_name' => 'Updated Company Name',
    ]);
});

it('can delete a personnel company', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    $company = PersonnelCompany::create([
        'company_code' => 'COMP01',
        'company_name' => 'Delete Company',
        'is_default' => false,
        'create_user_id' => $user->id,
    ]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token,
    ])->deleteJson('/api/v1/personnel-companies/' . $company->id);

    $response->assertStatus(200)
        ->assertJsonPath('status', 'success');

    $this->assertDatabaseMissing('personnel_companies', [
        'id' => $company->id,
    ]);
});
