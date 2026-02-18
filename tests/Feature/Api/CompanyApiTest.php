<?php

namespace Tests\Feature\Api;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CompanyApiTest extends TestCase
{
    use DatabaseTransactions;

    protected $token;
    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create a user and get token for requests
        $this->user = User::create([
            'username' => 'comptest', // Max 10 chars
            'employeeid' => 'COMPTEST',
            'firstname' => 'CompTest',
            'mpaswrd' => Hash::make('password'),
            'password' => Hash::make('password'),
            'mlevel' => 1,
            'category' => 1,
            'id_brc' => 1,
            'creby' => 'system',
            'cretime' => now(),
            'modby' => 'system',
            'modtime' => now(),
            'ccempl' => 'CT',
            'ntipe' => 0,
        ]);

        $this->token = $this->user->createToken('test-token')->plainTextToken;
    }

    public function test_api_companies_index()
    {
        // Create a few companies
        Company::create([
            'companyid' => 'TEST001',
            'compname' => 'Test Company A',
            'contname' => 'Contact A',
            'address1' => '123 Test St',
            'city' => 'Test City',
            'postalcode' => '12345',
            'cdempl' => 'TEST',
            'norigin' => 1,
            'hpnumber' => '08123456789',
            'id_brc' => 1,
            'category' => 1,
            'creby' => 'test',
            'cretime' => now(),
            'modby' => 'test',
            'modtime' => now(),
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson('/api/companies');

        $response->assertStatus(200)
                 ->assertJsonStructure(['data', 'current_page', 'last_page']);
    }

    public function test_api_companies_show_existing()
    {
        $company = Company::create([
            'companyid' => 'TEST002',
            'compname' => 'Test Company B',
            'contname' => 'Contact B',
            'address1' => '456 Test Ave',
            'city' => 'Testville',
            'postalcode' => '67890',
            'cdempl' => 'TEST',
            'norigin' => 1,
            'hpnumber' => '08123456789',
            'id_brc' => 1,
            'category' => 1,
            'creby' => 'test',
            'cretime' => now(),
            'modby' => 'test',
            'modtime' => now(),
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson('/api/companies/' . $company->companyid);

        $response->assertStatus(200)
                 ->assertJson(['companyid' => 'TEST002', 'compname' => 'Test Company B']);
    }

    public function test_api_companies_show_missing()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson('/api/companies/NONEXISTENT999');

        $response->assertStatus(404);
    }
}
