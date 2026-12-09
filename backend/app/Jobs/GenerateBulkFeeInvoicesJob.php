<?php

namespace App\Jobs;

use App\Services\FeeInvoiceService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class GenerateBulkFeeInvoicesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [60, 300, 900]; // 1 min, 5 min, 15 min

    public function __construct(
        public readonly array $data,
        // public readonly int $schoolId,
        // public readonly int $campusId,
        // public readonly int $classId,
        // public readonly string $billingMonth,
    ) {}

    public function handle(FeeInvoiceService $service): void
    {
        $result = $service->generateBulk($this->data);

        if ($result['status'] !== 'success') {
            // Persist the report somewhere retrievable — DB table, notification, log — 
            // since there's no request/response cycle to surface it through
            // FeeInvoiceGenerationReport::create([
            //     'campus_id' => $this->data['campus_id'] ?? null,
            //     'billing_month' => $result['billing_month'],
            //     'payload' => $result,
            // ]);
        }

        // if ($result['status'] === 'failed') {
        //     // genuinely nothing succeeded — worth throwing so job retry/failure tracking kicks in
        //     throw new BulkInvoiceGenerationFailedException($result['message']);
        // }
    }

    public function failed(Throwable $exception): void
    {
        Log::error('Bulk fee invoice generation failed', [
            'school_id' => $this->data['school_id'],
            'campus_id' => $this->data['campus_id'],
            'class_id' => $this->data['class_id'],
            'billing_month' => $this->data['billing_month'],
            'error' => $exception->getMessage(),
        ]);

        // Optional: notify an admin/Slack channel here
    }

    // Prevents duplicate jobs for the same campus-class-month sitting in the queue at once
    public function uniqueId(): string
    {
        return "{$this->data['campus_id']}-{$this->data['class_id']}-{$this->data['billing_month']}";
    }
}