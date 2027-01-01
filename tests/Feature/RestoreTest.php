<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RestoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_operator_cannot_restore_city(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'NTB']);
        $city = City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Kota Mataram']);
        $city->delete();
        $operator = User::factory()->create(['role' => 'operator']);

        $this->actingAs($operator, 'api')
            ->postJson("/api/cities/{$city->id}/restore")
            ->assertStatus(403);
    }

    public function test_admin_can_restore_city(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'NTB']);
        $city = City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Kota Mataram']);
        $city->delete();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin, 'api')
            ->postJson("/api/cities/{$city->id}/restore")
            ->assertOk();

        $this->assertNotSoftDeleted('cities', ['id' => $city->id]);
    }

    public function test_admin_cannot_restore_active_city_returns_409(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'NTB']);
        $city = City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Kota Mataram']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin, 'api')
            ->postJson("/api/cities/{$city->id}/restore")
            ->assertStatus(409);
    }

    public function test_admin_can_restore_district(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'NTB']);
        $city = City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Kota Mataram']);
        $district = District::create(['city_id' => $city->id, 'code' => '52.71.05', 'name' => 'Selaparang']);
        $district->delete();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin, 'api')
            ->postJson("/api/districts/{$district->id}/restore")
            ->assertOk();

        $this->assertNotSoftDeleted('districts', ['id' => $district->id]);
    }
}