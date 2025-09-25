<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Flat;
use Illuminate\Database\Seeder;

class FlatSeeder extends Seeder
{
    public function run(): void
    {
        $buildings = Building::all();

        foreach ($buildings as $building) {
            $flatCount = rand(5, 8);
            for ($i = 1; $i <= $flatCount; $i++) {
                $floorNumber = ceil($i / 2);
                $flatNumber = $floorNumber . str_pad(($i % 2 === 0 ? 2 : 1), 2, '0', STR_PAD_LEFT);

                Flat::create([
                    'flat_number' => $flatNumber,
                    'flat_owner_name' => 'Flat Owner ' . $flatNumber,
                    'flat_owner_phone' => '+12345678' . str_pad($i, 2, '0', STR_PAD_LEFT),
                    'flat_owner_email' => 'flatowner' . $flatNumber . '@example.com',
                    'building_id' => $building->id,
                    'tenant_id' => $building->house_owner_id,
                ]);
            }
        }
    }
}
