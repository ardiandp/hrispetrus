<?php

namespace App\Services;

use App\Enums\AttendanceStatus;
use App\Models\AttendanceLog;
use App\Models\Employee;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Throwable;

class AttendanceService
{
    /**
     * Determine attendance status from the clock-in time relative to the shift start.
     */
    public function computeStatus(string $clockIn, ?Shift $shift): string
    {
        if ($shift?->start_time && $clockIn > $shift->start_time) {
            return AttendanceStatus::Late->value;
        }

        return AttendanceStatus::Present->value;
    }

    /**
     * Import attendance rows from a CSV file, keyed by employee NIK and date.
     *
     * Expected columns: nik,date,clock_in,clock_out,status,device_source,remarks
     *
     * @return array{imported: int, updated: int, skipped: int, errors: array<int, string>}
     */
    public function importCsv(UploadedFile $file): array
    {
        $result = ['imported' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => []];

        $rows = $this->rows($file);
        $employeesByNik = Employee::with('shift')->get()->keyBy('nik');

        foreach ($rows as $line => $row) {
            $skipped = $this->validateRow($row);

            if ($skipped !== null) {
                $result['skipped']++;
                $result['errors'][] = __('Baris :line: :message', ['line' => $line, 'message' => $skipped]);

                continue;
            }

            $nik = trim((string) $row['nik']);
            $employee = $employeesByNik[$nik] ?? null;

            if ($employee === null) {
                $result['skipped']++;
                $result['errors'][] = __('Baris :line: NIK ":nik" tidak ditemukan.', ['line' => $line, 'nik' => $nik]);

                continue;
            }

            $date = Carbon::parse(trim((string) $row['date']))->toDateString();
            $clockIn = $this->parseTime($row['clock_in'] ?? null);
            $clockOut = $this->parseTime($row['clock_out'] ?? null);
            $deviceSource = trim((string) ($row['device_source'] ?? '')) ?: 'csv';
            $remarks = trim((string) ($row['remarks'] ?? '')) ?: null;

            $status = trim((string) ($row['status'] ?? ''));

            if ($status === '') {
                $status = $this->computeStatus($clockIn ?? now()->format('H:i:s'), $employee->shift);
            }

            $log = AttendanceLog::updateOrCreate(
                ['employee_id' => $employee->id, 'date' => $date],
                [
                    'clock_in' => $clockIn,
                    'clock_out' => $clockOut,
                    'status' => $status,
                    'device_source' => $deviceSource,
                    'remarks' => $remarks,
                ],
            );

            $log->wasRecentlyCreated ? $result['imported']++ : $result['updated']++;
        }

        return $result;
    }

    /**
     * Split raw CSV content into associative rows with column headers.
     *
     * @return Collection<int, array<string, string>>
     */
    private function rows(UploadedFile $file): Collection
    {
        $lines = preg_split('/\r\n|\r|\n/', (string) $file->get()) ?: [];
        $lines = array_values(array_filter($lines, fn (string $line) => trim($line) !== ''));

        $headers = null;
        $rows = collect();

        foreach ($lines as $line) {
            $cells = str_getcsv(preg_replace('/^\xEF\xBB\xBF/', '', $line) ?? '');

            if ($headers === null) {
                $normalized = array_map(fn ($cell) => strtolower(trim((string) $cell)), $cells);

                if (in_array('nik', $normalized, true)) {
                    $headers = array_map(fn ($cell) => trim((string) $cell), $cells);

                    continue;
                }

                $headers = ['nik', 'date', 'clock_in', 'clock_out', 'status', 'device_source', 'remarks'];
            }

            $row = [];

            foreach ($headers as $index => $header) {
                $row[strtolower($header)] = $cells[$index] ?? '';
            }

            $rows->push($row);
        }

        return $rows;
    }

    /**
     * Validate a row's required fields; return an error message or null when valid.
     */
    private function validateRow(array $row): ?string
    {
        if (trim((string) ($row['nik'] ?? '')) === '') {
            return __('NIK kosong.');
        }

        if (trim((string) ($row['date'] ?? '')) === '') {
            return __('Tanggal kosong.');
        }

        try {
            Carbon::parse(trim((string) $row['date']));
        } catch (Throwable) {
            return __('Format tanggal tidak valid.');
        }

        $status = trim((string) ($row['status'] ?? ''));

        if ($status !== '' && ! in_array($status, [AttendanceStatus::Present->value, AttendanceStatus::Late->value, AttendanceStatus::Absent->value], true)) {
            return __('Status ":status" tidak valid.', ['status' => $status]);
        }

        return null;
    }

    /**
     * Parse an optional clock value into H:i:s.
     */
    private function parseTime(mixed $value): ?string
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        try {
            return Carbon::parse(trim((string) $value))->format('H:i:s');
        } catch (Throwable) {
            return null;
        }
    }
}
