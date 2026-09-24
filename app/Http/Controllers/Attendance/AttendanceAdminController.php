<?php

namespace App\Http\Controllers\Attendance;

use App\Enums\AttendanceStatus;
use App\Http\Controllers\Controller;
use App\Models\AttendanceLog;
use App\Models\Division;
use App\Services\AttendanceService;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class AttendanceAdminController extends Controller
{
    public function __construct(private readonly AttendanceService $attendanceService) {}

    /**
     * Display processed attendance records with filters.
     */
    public function index(Request $request): View
    {
        $month = preg_match('/^\d{4}-\d{2}$/', $request->string('month')->toString()) > 0
            ? $request->string('month')->toString()
            : now()->format('Y-m');

        $query = AttendanceLog::with(['employee' => fn ($query) => $query->with(['division', 'position'])]);

        $start = CarbonImmutable::parse($month)->startOfMonth();
        $end = $start->endOfMonth();
        $query->whereBetween('date', [$start->toDateString(), $end->toDateString()]);

        if ($request->filled('division_id')) {
            $query->whereHas('employee', fn ($query) => $query->where('division_id', $request->integer('division_id')));
        }

        if ($request->filled('status')
            && in_array($request->string('status')->toString(), array_column(AttendanceStatus::cases(), 'value'), true)) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('q')) {
            $search = $request->string('q');
            $query->whereHas('employee', function ($query) use ($search) {
                $query->where('full_name', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        return view('attendance.admin.index', [
            'logs' => $query->orderByDesc('date')->orderBy('employee_id')->paginate(20)->withQueryString(),
            'month' => $month,
            'divisions' => Division::orderBy('code')->get(),
        ]);
    }

    /**
     * Show the CSV import form.
     */
    public function create(): View
    {
        return view('attendance.admin.import');
    }

    /**
     * Process an uploaded attendance CSV file.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        /** @var UploadedFile $file */
        $file = $request->file('file');

        $result = $this->attendanceService->importCsv($file);

        $message = __('Import selesai: :imported dibuat, :updated diperbarui, :skipped dilewati.', [
            'imported' => $result['imported'],
            'updated' => $result['updated'],
            'skipped' => $result['skipped'],
        ]);

        if ($result['skipped'] > 0) {
            return redirect()
                ->route('attendance.admin.import')
                ->with('warning', $message)
                ->with('importErrors', $result['errors']);
        }

        return redirect()
            ->route('attendance.admin.import')
            ->with('success', $message);
    }
}
