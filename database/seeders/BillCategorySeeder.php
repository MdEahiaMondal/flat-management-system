<?php

namespace Database\Seeders;

use App\Models\BillCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class BillCategorySeeder extends Seeder
{
    public function run(): void
    {
        $houseOwners = User::role('house_owner')->get();

        $categories = [
            ['name' => 'Electricity Bill', 'description' => 'Monthly electricity charges'],
            ['name' => 'Gas Bill', 'description' => 'Monthly gas charges'],
            ['name' => 'Water Bill', 'description' => 'Monthly water charges'],
            ['name' => 'Utility Charges', 'description' => 'Building maintenance and utility charges'],
            ['name' => 'Internet Bill', 'description' => 'Monthly internet charges'],
            ['name' => 'Security Charges', 'description' => 'Security service charges'],
        ];

        foreach ($houseOwners as $owner) {
            foreach ($categories as $category) {
                BillCategory::create([
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'tenant_id' => $owner->id,
                ]);
            }
        }
    }
}
