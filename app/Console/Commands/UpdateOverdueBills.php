<?php

namespace App\Console\Commands;

use App\Models\Bill;
use Illuminate\Console\Command;

class UpdateOverdueBills extends Command
{
    protected $signature = 'bills:update-overdue';
    protected $description = 'Update bills status to overdue when due date has passed';

    public function handle()
    {
        $updatedCount = Bill::where('status', 'unpaid')
            ->where('due_date', '<', now())
            ->update(['status' => 'overdue']);

        $this->info("Updated {$updatedCount} bills to overdue status.");

        return Command::SUCCESS;
    }
}
