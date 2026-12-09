<?php

namespace App\Console\Commands;

use App\Models\Campus;
use App\Models\SchoolClass;
use App\Jobs\GenerateBulkFeeInvoicesJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class GenerateMonthlyFeeInvoicesCommand extends Command
{
    protected $signature = 'fee:generate-monthly-invoices
                            {--month= : Billing month in Y-m format, defaults to current month}';

    protected $description = 'Dispatch bulk fee invoice generation jobs for every campus-class pair';

    public function handle(): int
    {
        
        $billingMonth = $this->option('month') ?? now()->format('Y-m');

        $campusClassPairs = SchoolClass::query()
            ->where('status', 'active')
            ->with('campus')
            ->get(['id', 'campus_id'])
            ->filter(fn ($class) => $class->campus && $class->campus->status === 'active');

        if ($campusClassPairs->isEmpty()) {
            $this->warn('No active campus-class pairs found. Nothing dispatched.');
            return self::SUCCESS;
        }

        $dispatchedCount = 0;

        foreach ($campusClassPairs as $pair) {
            $data = [
                'school_id' => $pair->campus->school_id,
                'campus_id' => $pair->campus_id,
                'class_id' => $pair->id,
                'billing_month' => $billingMonth,
            ];
            GenerateBulkFeeInvoicesJob::dispatch($data);

            $dispatchedCount++;
        }

        Log::info('Monthly fee invoice generation dispatched', [
            'billing_month' => $billingMonth,
            'jobs_dispatched' => $dispatchedCount,
        ]);

        $this->info("Dispatched {$dispatchedCount} bulk invoice generation jobs for {$billingMonth}.");

        return self::SUCCESS;
    }
}