<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CityApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_cannot_access_cities(): void
    {
        $this->getJson('/api/cities')->assertStatus(401);
    }

    public function test_user_cannot_create_city(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'NTB']);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user, 'api')
            ->postJson('/api/cities', [
                'province_id' => $province->id,
                'code' => '52.71',
                'name' => 'Kota Mataram',
            ])
            ->assertStatus(403);
    }

    public function test_operator_can_create_and_update_city(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'NTB']);
        $operator = User::factory()->create(['role' => 'operator']);

        $response = $this->actingAs($operator, 'api')
            ->postJson('/api/cities', [
                'province_id' => $province->id,
                'code' => '52.71',
                'name' => 'Mataram',
            ])
            ->assertStatus(201);

        $cityId = $response->json('data.id');

        $this->actingAs($operator, 'api')
            ->patchJson("/api/cities/{$cityId}", ['name' => 'Kota Mataram'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Kota Mataram');
    }

    public function test_delete_city_with_districts_returns_409(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'NTB']);
        $city = City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Kota Mataram']);
        District::create(['city_id' => $city->id, 'code' => '52.71.05', 'name' => 'Selaparang']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin, 'api')
            ->deleteJson("/api/cities/{$city->id}")
            ->assertStatus(409);
    }
}