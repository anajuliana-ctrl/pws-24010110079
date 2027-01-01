<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_district_writes_audit_log(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'NTB']);
        $city = City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Kota Mataram']);
        $operator = User::factory()->create(['role' => 'operator']);

        $log = $this->captureLog('audit');

        $this->actingAs($operator, 'api')
            ->postJson('/api/districts', [
                'city_id' => $city->id,
                'code' => '52.71.05',
                'name' => 'Selaparang',
            ])
            ->assertStatus(201);

        $lines = $this->logLines($log);
        $this->assertCount(1, $lines);
        $this->assertSame('district.created', $lines[0]['message']);
        $this->assertSame($operator->id, $lines[0]['context']['user_id']);
        $this->assertArrayHasKey('name', $lines[0]['context']['changes']);
        $this->assertNull($lines[0]['context']['changes']['name']['old']);
        $this->assertSame('Selaparang', $lines[0]['context']['changes']['name']['new']);
        $this->assertArrayNotHasKey('id', $lines[0]['context']['changes']);
    }

    public function test_update_city_writes_only_changed_columns(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'NTB']);
        $city = City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Mataram']);
        $operator = User::factory()->create(['role' => 'operator']);

        $log = $this->captureLog('audit');

        $this->actingAs($operator, 'api')
            ->patchJson("/api/cities/{$city->id}", ['name' => 'Kota Mataram'])
            ->assertOk();

        $lines = $this->logLines($log);
        $this->assertCount(1, $lines);
        $this->assertSame('city.updated', $lines[0]['message']);
        $this->assertSame('Mataram', $lines[0]['context']['changes']['name']['old']);
        $this->assertSame('Kota Mataram', $lines[0]['context']['changes']['name']['new']);
        $this->assertArrayNotHasKey('code', $lines[0]['context']['changes']);
    }

    public function test_restore_city_writes_single_restored_log(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'NTB']);
        $city = City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Kota Mataram']);
        $city->delete();
        $admin = User::factory()->create(['role' => 'admin']);

        $log = $this->captureLog('audit');

        $this->actingAs($admin, 'api')
            ->postJson("/api/cities/{$city->id}/restore")
            ->assertOk();

        $lines = $this->logLines($log);
        $this->assertCount(1, $lines);
        $this->assertSame('city.restored', $lines[0]['message']);
    }

    public function test_rejected_request_does_not_write_audit_log(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'NTB']);
        $city = City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Kota Mataram']);
        $user = User::factory()->create(['role' => 'user']);

        $log = $this->captureLog('audit');

        $this->actingAs($user, 'api')
            ->patchJson("/api/cities/{$city->id}", ['name' => 'Baru'])
            ->assertStatus(403);

        $this->assertCount(0, $this->logLines($log));
    }
}