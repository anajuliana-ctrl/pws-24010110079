<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'RIAU')->firstOrFail();

        $cities = [
            ['code' => '14.05', 'name' => 'Kabupaten Siak'],
            ['code' => '14.06', 'name' => 'Kabupaten Kampar'],
            ['code' => '14.71', 'name' => 'Kota Pekanbaru'],
            ['code' => '14.73', 'name' => 'Kota Dumai'],
        ];

        foreach ($cities as $city) {
            City::create($city + ['province_id' => $province->id]);
        }
    }
}
