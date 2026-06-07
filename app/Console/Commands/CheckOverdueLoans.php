<?php

namespace App\Console\Commands;

use App\Models\Loan;
use App\Services\ActivityLogger;
use Illuminate\Console\Command;

class CheckOverdueLoans extends Command
{
    protected $signature   = 'library:check-overdue';
    protected $description = 'Tandai pinjaman aktif yang melewati tanggal jatuh tempo sebagai terlambat (overdue).';

    public function handle(): int
    {
        $updated = Loan::where('status', 'active')
            ->where('due_at', '<', now()->startOfDay())
            ->update(['status' => 'overdue']);

        ActivityLogger::log(
            'system.overdue_check',
            "Cron check-overdue: {$updated} pinjaman ditandai terlambat",
            null,
            ['updated_count' => $updated],
            null // sistem, bukan user
        );

        $this->info("✅ {$updated} pinjaman ditandai sebagai terlambat.");

        return self::SUCCESS;
    }
}
