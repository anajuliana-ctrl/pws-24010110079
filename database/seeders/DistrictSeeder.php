<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districtsByCity = [
            '14.01' => [
                ['code' => '14.01.01', 'name' => 'Bangkinang Kota'],
                ['code' => '14.01.02', 'name' => 'Kampar'],
            ],
            '14.03' => [
                ['code' => '14.03.01', 'name' => 'Bengkalis'],
                ['code' => '14.03.09', 'name' => 'Mandau'],
            ],
            '14.71' => [
                ['code' => '14.71.01', 'name' => 'Sukajadi'],
                ['code' => '14.71.02', 'name' => 'Pekanbaru Kota'],
            ],
            '14.72' => [
                ['code' => '14.72.01', 'name' => 'Dumai Barat'],
                ['code' => '14.72.02', 'name' => 'Dumai Timur'],
            ],
        ];

        foreach ($districtsByCity as $cityCode => $districts) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($districts as $district) {
                District::create([
                    'city_id' => $city->id,
                    'code' => $district['code'],
                    'name' => $district['name'],
                ]);
            }
        }
    }
}