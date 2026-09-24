<?php

namespace Tests\Unit;

use App\Models\Employee;
use App\Models\Shift;
use App\Services\AttendanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AttendanceServiceTest extends TestCase
{
    use RefreshDatabase;

    public function service(): AttendanceService
    {
        return app(AttendanceService::class);
    }

    public function test_compute_status_is_present_when_on_time(): void
    {
        $shift = Shift::factory()->create(['start_time' => '08:00:00']);

        $this->assertSame('present', $this->service()->computeStatus('08:00:00', $shift));
        $this->assertSame('present', $this->service()->computeStatus('07:45:00', $shift));
    }

    public function test_compute_status_is_late_after_shift_start(): void
    {
        $shift = Shift::factory()->create(['start_time' => '08:00:00']);

        $this->assertSame('late', $this->service()->computeStatus('08:01:00', $shift));
    }

    public function test_compute_status_is_present_without_shift(): void
    {
        $this->assertSame('present', $this->service()->computeStatus('09:00:00', null));
    }

    public function test_import_creates_and_upserts_attendance_rows(): void
    {
        $employee = Employee::factory()->create(['nik' => 'KRY-IMPORT-01']);

        $csv = "nik,date,clock_in,clock_out,status,device_source,remarks\n"
            ."KRY-IMPORT-01,2026-09-01,08:00:00,17:00:00,present,device_1,biasa\n"
            ."KRY-IMPORT-01,2026-09-02,08:00:00,17:00:00,late,device_1,\n";

        $file = UploadedFile::fake()->createWithContent('attendance.csv', $csv);

        $result = $this->service()->importCsv($file);

        $this->assertSame(2, $result['imported']);
        $this->assertSame(0, $result['skipped']);

        $this->assertDatabaseHas('attendance_logs', [
            'employee_id' => $employee->id,
            'date' => '2026-09-01',
            'clock_in' => '08:00:00',
            'clock_out' => '17:00:00',
            'status' => 'present',
            'device_source' => 'device_1',
        ]);

        $this->assertDatabaseHas('attendance_logs', [
            'employee_id' => $employee->id,
            'date' => '2026-09-02',
            'status' => 'late',
        ]);
    }

    public function test_import_computes_status_when_left_blank(): void
    {
        $shift = Shift::factory()->create(['start_time' => '08:00:00']);
        $employee = Employee::factory()->create(['nik' => 'KRY-IMPORT-02', 'shift_id' => $shift->id]);

        $csv = "nik,date,clock_in\nKRY-IMPORT-02,2026-09-03,08:15:00\n";

        $result = $this->service()->importCsv(UploadedFile::fake()->createWithContent('a.csv', $csv));

        $this->assertSame(1, $result['imported']);
        $this->assertDatabaseHas('attendance_logs', [
            'employee_id' => $employee->id,
            'date' => '2026-09-03',
            'status' => 'late',
            'device_source' => 'csv',
        ]);
    }

    public function test_import_skips_unknown_nik_and_invalid_rows(): void
    {
        Employee::factory()->create(['nik' => 'KRY-IMPORT-03']);

        $csv = "KRY-IMPORT-03,2026-09-04,08:00:00\n"
            ."NIK-TIDAK-ADA,2026-09-04,08:00:00\n"
            ."KRY-IMPORT-03,tanggal-salah,08:00:00\n"
            .",2026-09-04,08:00:00\n";

        $result = $this->service()->importCsv(UploadedFile::fake()->createWithContent('a.csv', $csv));

        $this->assertSame(1, $result['imported']);
        $this->assertSame(3, $result['skipped']);
        $this->assertCount(3, $result['errors']);
    }

    public function test_import_reimports_same_employee_and_date_as_update(): void
    {
        $employee = Employee::factory()->create(['nik' => 'KRY-IMPORT-04']);

        $csv = "nik,date,clock_in,clock_out,status\nKRY-IMPORT-04,2026-09-05,08:00:00,17:00:00,present\n";

        $file = UploadedFile::fake()->createWithContent('a.csv', $csv);
        $this->service()->importCsv($file);

        $csv2 = "nik,date,clock_in,clock_out,status\nKRY-IMPORT-04,2026-09-05,08:30:00,17:30:00,late\n";
        $result = $this->service()->importCsv(UploadedFile::fake()->createWithContent('b.csv', $csv2));

        $this->assertSame(0, $result['imported']);
        $this->assertSame(1, $result['updated']);
        $this->assertDatabaseCount('attendance_logs', 1);

        $this->assertDatabaseHas('attendance_logs', [
            'employee_id' => $employee->id,
            'date' => '2026-09-05',
            'clock_in' => '08:30:00',
            'status' => 'late',
        ]);
    }
}
