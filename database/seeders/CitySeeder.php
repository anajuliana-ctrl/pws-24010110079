<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', '14')->firstOrFail();

        $cities = [
            ['code' => '14.01', 'name' => 'Kabupaten Kampar'],
            ['code' => '14.03', 'name' => 'Kabupaten Bengkalis'],
            ['code' => '14.71', 'name' => 'Kota Pekanbaru'],
            ['code' => '14.72', 'name' => 'Kota Dumai'],
        ];

        foreach ($cities as $city) {
            City::create([
                'province_id' => $province->id,
                'code' => $city['code'],
                'name' => $city['name'],
            ]);
        }
    }
}