<?php

namespace App\Notifications;

use Carbon\CarbonImmutable;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PayrollGenerated extends Notification
{
    use Queueable;

    /**
     * @param  array{generated: int, updated: int, skipped: int}  $result
     */
    public function __construct(
        public int $month,
        public int $year,
        public array $result,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $monthName = CarbonImmutable::create($this->year, $this->month, 1)->format('F Y');

        return [
            'title' => 'Payroll '.$monthName,
            'message' => 'Pembuatan payroll selesai: '.$this->result['generated'].' baru, '
                .$this->result['updated'].' diperbarui, '.$this->result['skipped'].' dilewati.',
            'url' => route('payroll.admin.index').'?month='.$this->month.'&year='.$this->year,
        ];
    }
}
