<?php


namespace Database\Seeders;

use App\Models\Building;
use App\Models\User;
use Illuminate\Database\Seeder;

class BuildingSeeder extends Seeder
{
    public function run(): void
    {
        $houseOwners = User::role('house_owner')->get();

        foreach ($houseOwners as $owner) {
            Building::create([
                'name' => $owner->name . "'s Building",
                'address' => $owner->address,
                'house_owner_id' => $owner->id,
                'tenant_id' => $owner->id,
            ]);

            if ($owner->id === $houseOwners->first()->id) {
                Building::create([
                    'name' => $owner->name . "'s Second Building",
                    'address' => '999 Second Building St, Building City',
                    'house_owner_id' => $owner->id,
                    'tenant_id' => $owner->id,
                ]);
            }
        }
    }
}
