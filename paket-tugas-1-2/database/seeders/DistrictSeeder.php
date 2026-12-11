<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            '14.05' => [
                ['code' => '14.05.01', 'name' => 'Siak'],
                ['code' => '14.05.02', 'name' => 'Sungai Apit'],
            ],
            '14.06' => [
                ['code' => '14.06.01', 'name' => 'Kampar Kiri'],
                ['code' => '14.06.02', 'name' => 'Kampar Kiri Hulu'],
            ],
            '14.71' => [
                ['code' => '14.71.01', 'name' => 'Tampan'],
                ['code' => '14.71.02', 'name' => 'Payung Sekaki'],
            ],
            '14.73' => [
                ['code' => '14.73.01', 'name' => 'Dumai Barat'],
                ['code' => '14.73.02', 'name' => 'Dumai Timur'],
            ],
        ];

        foreach ($data as $cityCode => $districts) {
            $city = City::where('code', $cityCode)->firstOrFail();
            foreach ($districts as $district) {
                District::create($district + ['city_id' => $city->id]);
            }
        }
    }
}
