<?php

namespace App\Jobs;

use App\Models\User;
use App\Notifications\PayrollGenerated;
use App\Services\PayrollService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Notification;

class GeneratePayrollJob implements ShouldQueue
{
    use Queueable;

    public int $timeout = 300;

    public function __construct(
        public int $month,
        public int $year,
        public ?int $userId = null,
    ) {}

    public function handle(PayrollService $payrollService): void
    {
        $result = $payrollService->generate($this->month, $this->year);

        if ($this->userId !== null) {
            Notification::send(User::find($this->userId), new PayrollGenerated($this->month, $this->year, $result));
        }
    }
}
