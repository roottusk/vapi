<?php

namespace Tests\Feature;

use App\Models\API1Users;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * vAPI's API1Users Table is User-Level [One flat Table, no Company or
 * Tenant Column], not the Multi-Tenant Model the Brief asks us to test for...
 *
 * My explicit Assumption here is that I am treating "another user's record" as
 * the Stand-In for "another tenant's record." In a real Payroll System
 * this same Test would add a company_id Column to API1Users and assert
 * that a User scoped to company_id=1 cannot read or update a Record where
 * company_id=2, which is the same Forbidden-On-Mismatch Assertion below,
 * just keyed on company_id instead of user id...
 */
class Api1TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    private function authHeader(string $username, string $password): string
    {
        return base64_encode("$username:$password");
    }

    public function test_user_cannot_read_another_tenants_record()
    {
        $companyA = API1Users::create([
            'username' => 'companyA_employee',
            'password' => 'passA123',
            'name' => 'Employee A',
            'course' => 'n/a',
        ]);

        $companyB = API1Users::create([
            'username' => 'companyB_employee',
            'password' => 'passB123',
            'name' => 'Employee B',
            'course' => 'n/a',
        ]);

        $token = $this->authHeader('companyA_employee', 'passA123');

        // Employee A tries to read Employee B's Record by walking the ID,
        // which is the Cross-Tenant Payslip Read described in the Brief...
        $response = $this->withHeaders(['Authorization-Token' => $token])
            ->get("/vapi/api1/user/{$companyB->id}");

        $response->assertStatus(403);
        $response->assertJsonMissing(['username' => 'companyB_employee']);
    }

    public function test_user_cannot_update_another_tenants_record()
    {
        $companyA = API1Users::create([
            'username' => 'companyA_employee2',
            'password' => 'passA123',
            'name' => 'Employee A2',
            'course' => 'n/a',
        ]);

        $companyB = API1Users::create([
            'username' => 'companyB_employee2',
            'password' => 'passB123',
            'name' => 'Employee B2',
            'course' => 'n/a',
        ]);

        $token = $this->authHeader('companyA_employee2', 'passA123');

        $response = $this->withHeaders(['Authorization-Token' => $token])
            ->put("/vapi/api1/user/{$companyB->id}", ['name' => 'HACKED']);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('a_p_i1_users', [
            'id' => $companyB->id,
            'name' => 'HACKED',
        ]);
    }

    public function test_user_can_still_read_and_update_their_own_record()
    {
        $user = API1Users::create([
            'username' => 'self_service_user',
            'password' => 'pass123',
            'name' => 'Self User',
            'course' => 'n/a',
        ]);

        $token = $this->authHeader('self_service_user', 'pass123');

        $response = $this->withHeaders(['Authorization-Token' => $token])
            ->get("/vapi/api1/user/{$user->id}");

        $response->assertStatus(200);

        $this->withHeaders(['Authorization-Token' => $token])
            ->put("/vapi/api1/user/{$user->id}", ['name' => 'Self User Updated'])
            ->assertStatus(200);

        $this->assertDatabaseHas('a_p_i1_users', [
            'id' => $user->id,
            'name' => 'Self User Updated',
        ]);
    }
}
