<?php

use App\Http\Controllers\AiChatController;
use App\Http\Controllers\Approvals\LeaveApprovalController;
use App\Http\Controllers\Attendance\AttendanceAdminController;
use App\Http\Controllers\Attendance\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\Ess\LeaveRequestController;
use App\Http\Controllers\GA\GaLogBookController;
use App\Http\Controllers\GA\MeetingRoomBookingController;
use App\Http\Controllers\GA\MeetingRoomController;
use App\Http\Controllers\Master\DepartmentController;
use App\Http\Controllers\Master\DivisionController;
use App\Http\Controllers\Master\EmployeeController;
use App\Http\Controllers\Master\HolidayController;
use App\Http\Controllers\Master\LeaveTypeController;
use App\Http\Controllers\Master\PositionController;
use App\Http\Controllers\Master\ShiftController;
use App\Http\Controllers\Master\SubDepartmentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Payroll\PayrollAdminController;
use App\Http\Controllers\Payroll\PayrollController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Recruitment\CandidateController;
use App\Http\Controllers\Recruitment\RecruitmentApprovalController;
use App\Http\Controllers\Recruitment\RecruitmentController;
use App\Http\Controllers\Training\TrainingController;
use App\Http\Controllers\Training\TrainingRegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->prefix('master')->name('master.')->group(function () {
    Route::resource('divisions', DivisionController::class)->middleware('role:super-admin,hr');
    Route::resource('departments', DepartmentController::class)->middleware('role:super-admin,hr');
    Route::resource('sub-departments', SubDepartmentController::class)->middleware('role:super-admin,hr');
    Route::resource('positions', PositionController::class)->middleware('role:super-admin,hr');
    Route::resource('shifts', ShiftController::class)->middleware('role:super-admin,hr,ga');
    Route::resource('leave-types', LeaveTypeController::class)->middleware('role:super-admin,hr');
    Route::resource('holidays', HolidayController::class)->middleware('role:super-admin,hr,ga');
    Route::resource('employees', EmployeeController::class)->middleware('role:super-admin,hr');
});

Route::middleware(['auth', 'verified'])->prefix('ess')->name('ess.')->group(function () {
    Route::get('leave-requests', [LeaveRequestController::class, 'index'])->name('leave-requests.index');
    Route::get('leave-requests/create', [LeaveRequestController::class, 'create'])->name('leave-requests.create');
    Route::post('leave-requests', [LeaveRequestController::class, 'store'])->name('leave-requests.store');
    Route::get('leave-requests/{leaveRequest}', [LeaveRequestController::class, 'show'])->name('leave-requests.show');
    Route::post('leave-requests/{leaveRequest}/cancel', [LeaveRequestController::class, 'cancel'])->name('leave-requests.cancel');
});

Route::middleware(['auth', 'verified'])->prefix('approvals')->name('approvals.')->group(function () {
    Route::get('leave-requests', [LeaveApprovalController::class, 'index'])->name('leave-requests.index');
    Route::get('leave-requests/{leaveRequest}', [LeaveApprovalController::class, 'show'])->name('leave-requests.show');
    Route::patch('leave-requests/{leaveRequest}/approve', [LeaveApprovalController::class, 'approve'])->name('leave-requests.approve');
    Route::patch('leave-requests/{leaveRequest}/reject', [LeaveApprovalController::class, 'reject'])->name('leave-requests.reject');
});

Route::middleware(['auth', 'verified'])->prefix('attendance')->name('attendance.')->group(function () {
    Route::get('/', [AttendanceController::class, 'index'])->name('index');
    Route::post('/check-in', [AttendanceController::class, 'checkIn'])->name('check-in');
    Route::post('/check-out', [AttendanceController::class, 'checkOut'])->name('check-out');

    Route::get('/admin', [AttendanceAdminController::class, 'index'])->middleware('role:super-admin,hr,ga')->name('admin.index');
    Route::get('/import', [AttendanceAdminController::class, 'create'])->middleware('role:super-admin,hr,ga')->name('admin.import');
    Route::post('/import', [AttendanceAdminController::class, 'store'])->middleware('role:super-admin,hr,ga')->name('admin.import.store');
});

Route::middleware(['auth', 'verified'])->prefix('payroll')->name('payroll.')->group(function () {
    Route::get('/', [PayrollController::class, 'index'])->name('index');
    Route::get('/{payroll}', [PayrollController::class, 'show'])->name('show');
});

Route::middleware(['auth', 'verified'])->prefix('payroll-admin')->name('payroll.admin.')->group(function () {
    Route::get('/', [PayrollAdminController::class, 'index'])->middleware('role:super-admin,hr')->name('index');
    Route::post('/generate', [PayrollAdminController::class, 'generate'])->middleware('role:super-admin,hr')->name('generate');
    Route::get('/{payroll}/edit', [PayrollAdminController::class, 'edit'])->middleware('role:super-admin,hr')->name('edit');
    Route::put('/{payroll}', [PayrollAdminController::class, 'update'])->middleware('role:super-admin,hr')->name('update');
    Route::get('/{payroll}', [PayrollAdminController::class, 'show'])->middleware('role:super-admin,hr')->name('show');
});

Route::middleware(['auth', 'verified'])->prefix('ai-chat')->name('ai-chat.')->group(function () {
    Route::get('/', [AiChatController::class, 'index'])->name('index');
    Route::post('/', [AiChatController::class, 'store'])->name('store');
    Route::get('/{session}', [AiChatController::class, 'show'])->name('show');
    Route::post('/{session}/message', [AiChatController::class, 'message'])->name('message');
});

Route::middleware(['auth', 'verified'])->prefix('hr-documents')->name('hr-documents.')->middleware('role:super-admin,hr')->group(function () {
    Route::get('/', [DocumentController::class, 'index'])->name('index');
    Route::post('/', [DocumentController::class, 'store'])->name('store');
    Route::delete('/{document}', [DocumentController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth', 'verified'])->prefix('recruitment/approvals')->name('recruitment.approval.')->group(function () {
    Route::get('/', [RecruitmentApprovalController::class, 'index'])->middleware('role:super-admin,hr,manager')->name('index');
    Route::patch('/{recruitment}/approve', [RecruitmentApprovalController::class, 'approve'])->middleware('role:super-admin,hr,manager')->name('approve');
    Route::patch('/{recruitment}/reject', [RecruitmentApprovalController::class, 'reject'])->middleware('role:super-admin,hr,manager')->name('reject');
});

Route::middleware(['auth', 'verified'])->prefix('recruitment')->name('recruitment.')->group(function () {
    Route::get('/', [RecruitmentController::class, 'index'])->middleware('role:super-admin,hr')->name('index');
    Route::get('/create', [RecruitmentController::class, 'create'])->middleware('role:super-admin,hr')->name('create');
    Route::post('/', [RecruitmentController::class, 'store'])->middleware('role:super-admin,hr')->name('store');
    Route::get('/{recruitment}', [RecruitmentController::class, 'show'])->middleware('role:super-admin,hr')->name('show');
    Route::patch('/{recruitment}/close', [RecruitmentController::class, 'close'])->middleware('role:super-admin,hr')->name('close');
    Route::delete('/{recruitment}', [RecruitmentController::class, 'destroy'])->middleware('role:super-admin,hr')->name('destroy');

    Route::post('/{recruitment}/candidates', [CandidateController::class, 'store'])->middleware('role:super-admin,hr')->name('candidates.store');
    Route::patch('/{recruitment}/candidates/{candidate}', [CandidateController::class, 'update'])->middleware('role:super-admin,hr')->name('candidates.update');
    Route::delete('/{recruitment}/candidates/{candidate}', [CandidateController::class, 'destroy'])->middleware('role:super-admin,hr')->name('candidates.destroy');
});

Route::middleware(['auth', 'verified'])->prefix('training')->name('training.')->group(function () {
    Route::get('/', [TrainingController::class, 'index'])->name('index');
    Route::post('/{training}/register', [TrainingRegistrationController::class, 'register'])->name('register');
    Route::post('/{training}/registrations/{registration}/unregister', [TrainingRegistrationController::class, 'unregister'])->name('unregister');
    Route::get('/{training}/registrations/{registration}/certificate', [TrainingController::class, 'downloadCertificate'])->name('certificate.download');
});

Route::middleware(['auth', 'verified', 'role:super-admin,hr'])->prefix('training-admin')->name('training.admin.')->group(function () {
    Route::get('/', [TrainingController::class, 'adminIndex'])->name('index');
    Route::get('/create', [TrainingController::class, 'create'])->name('create');
    Route::post('/', [TrainingController::class, 'store'])->name('store');
    Route::get('/{training}', [TrainingController::class, 'show'])->name('show');
    Route::delete('/{training}', [TrainingController::class, 'destroy'])->name('destroy');

    Route::patch('/{training}/registrations/{registration}', [TrainingRegistrationController::class, 'update'])->name('registrations.update');
    Route::delete('/{training}/registrations/{registration}', [TrainingRegistrationController::class, 'destroy'])->name('registrations.destroy');
});

Route::middleware(['auth', 'verified'])->prefix('meeting-room')->name('meeting-room.')->group(function () {
    Route::get('/', [MeetingRoomBookingController::class, 'index'])->name('index');
    Route::post('/book', [MeetingRoomBookingController::class, 'store'])->name('book');
    Route::post('/bookings/{booking}/cancel', [MeetingRoomBookingController::class, 'cancel'])->name('cancel');
});

Route::middleware(['auth', 'verified', 'role:super-admin,ga'])->prefix('ga-log-book')->name('ga-log-book.')->group(function () {
    Route::get('/', [GaLogBookController::class, 'index'])->name('index');
    Route::post('/', [GaLogBookController::class, 'store'])->name('store');
    Route::delete('/{entry}', [GaLogBookController::class, 'destroy'])->name('destroy');
    Route::get('/{entry}/download', [GaLogBookController::class, 'download'])->name('download');
});

Route::middleware(['auth', 'verified', 'role:super-admin,hr,ga'])->prefix('meeting-room/admin')->name('meeting-room.admin.')->group(function () {
    Route::get('/', [MeetingRoomController::class, 'adminIndex'])->name('index');
    Route::post('/rooms', [MeetingRoomController::class, 'storeRoom'])->name('rooms.store');
    Route::delete('/rooms/{room}', [MeetingRoomController::class, 'destroyRoom'])->name('rooms.destroy');
    Route::post('/bookings/{booking}/cancel', [MeetingRoomController::class, 'adminCancelBooking'])->name('cancel');
});

Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}', [NotificationController::class, 'read'])->name('notifications.read');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
