<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DistrictApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_cannot_access_districts(): void
    {
        $this->getJson('/api/districts')->assertStatus(401);
    }

    public function test_user_cannot_create_district(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'NTB']);
        $city = City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Kota Mataram']);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user, 'api')
            ->postJson('/api/districts', [
                'city_id' => $city->id,
                'code' => '52.71.05',
                'name' => 'Selaparang',
            ])
            ->assertStatus(403);
    }

    public function test_operator_can_create_update_and_delete_district(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'NTB']);
        $city = City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Kota Mataram']);
        $operator = User::factory()->create(['role' => 'operator']);

        $response = $this->actingAs($operator, 'api')
            ->postJson('/api/districts', [
                'city_id' => $city->id,
                'code' => '52.71.05',
                'name' => 'Selaparang',
            ])
            ->assertStatus(201);

        $districtId = $response->json('data.id');

        $this->actingAs($operator, 'api')
            ->patchJson("/api/districts/{$districtId}", ['name' => 'Selaparang Baru'])
            ->assertOk();

        $this->actingAs($operator, 'api')
            ->deleteJson("/api/districts/{$districtId}")
            ->assertStatus(204);
    }

    public function test_can_list_districts_by_city(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'NTB']);
        $city = City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Kota Mataram']);
        District::create(['city_id' => $city->id, 'code' => '52.71.05', 'name' => 'Selaparang']);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user, 'api')
            ->getJson("/api/cities/{$city->id}/districts")
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }
}