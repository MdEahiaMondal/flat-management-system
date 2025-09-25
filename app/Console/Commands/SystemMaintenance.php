<?php

namespace App\Console\Commands;

use App\Models\Bill;
use Illuminate\Console\Command;

class SystemMaintenance extends Command
{
    protected $signature = 'system:maintain {--update-overdue : Update overdue bills}';
    protected $description = 'Perform system maintenance tasks';

    public function handle()
    {
        $this->info('Starting system maintenance...');

        if ($this->option('update-overdue')) {
            $this->updateOverdueBills();
        }

        $this->cleanupOldSessions();
        $this->optimizeDatabase();

        $this->info('System maintenance completed!');
        return Command::SUCCESS;
    }

    private function updateOverdueBills()
    {
        $count = Bill::where('status', 'unpaid')
            ->where('due_date', '<', now())
            ->update(['status' => 'overdue']);

        $this->info("Updated {$count} bills to overdue status.");
    }

    private function cleanupOldSessions()
    {
        $this->info('Cleaning up old sessions...');
        $this->call('session:gc');
    }

    private function optimizeDatabase()
    {
        $this->info('Optimizing database tables...');
    }
}
