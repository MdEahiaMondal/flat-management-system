<?php

namespace Database\Seeders;

use App\Models\Bill;
use App\Models\BillCategory;
use App\Models\Flat;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class BillSeeder extends Seeder
{
    public function run(): void
    {
        $flats = Flat::all();
        $months = ['2024-01', '2024-02', '2024-03', '2024-04', '2024-05'];

        foreach ($flats as $flat) {
            $categories = BillCategory::where('tenant_id', $flat->tenant_id)->get();

            foreach ($months as $month) {
                foreach ($categories as $category) {
                    if (rand(1, 100) <= 80) {
                        $amount = $this->getAmountForCategory($category->name);
                        $status = $this->getRandomStatus();
                        $dueDate = Carbon::createFromFormat('Y-m', $month)->addDays(15);

                        Bill::create([
                            'flat_id' => $flat->id,
                            'bill_category_id' => $category->id,
                            'month' => $month,
                            'amount' => $amount,
                            'due_amount' => $status === 'unpaid' ? rand(0, 50) : 0,
                            'status' => $status,
                            'due_date' => $dueDate,
                            'paid_date' => $status === 'paid' ? $dueDate->addDays(rand(-10, 10)) : null,
                            'notes' => $status === 'overdue' ? 'Payment overdue' : null,
                            'tenant_id' => $flat->tenant_id,
                        ]);
                    }
                }
            }
        }
    }

    private function getAmountForCategory(string $categoryName): float
    {
        return match ($categoryName) {
            'Electricity Bill' => rand(50, 200),
            'Gas Bill' => rand(30, 100),
            'Water Bill' => rand(20, 80),
            'Utility Charges' => rand(100, 300),
            'Internet Bill' => rand(25, 75),
            'Security Charges' => rand(50, 150),
            default => rand(50, 150),
        };
    }

    private function getRandomStatus(): string
    {
        $statuses = ['paid', 'unpaid', 'overdue'];
        $weights = [60, 30, 10];

        $random = rand(1, 100);
        if ($random <= $weights[0]) return $statuses[0];
        if ($random <= $weights[0] + $weights[1]) return $statuses[1];
        return $statuses[2];
    }
}
