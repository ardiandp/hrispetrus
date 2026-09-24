<?php

namespace App\Console\Commands;

use App\Jobs\GeneratePayrollJob;
use App\Services\PayrollService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;

#[Signature('payroll:generate {month} {year} {--sync : Jalankan langsung tanpa antrian}')]
#[Description('Generate payroll records untuk seluruh karyawan aktif pada periode tertentu')]
class GeneratePayroll extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $month = (int) $this->argument('month');
        $year = (int) $this->argument('year');

        $this->components->info("Memproses payroll periode {$month}/{$year}...");

        $job = new GeneratePayrollJob($month, $year, Auth::id());

        if ($this->option('sync')) {
            $job->handle(app(PayrollService::class));
            $this->components->info('Selesai.');
        } else {
            dispatch($job->onQueue('payroll'));
            $this->components->info('Job payroll dikirim ke antrian.');
        }

        return self::SUCCESS;
    }
}
