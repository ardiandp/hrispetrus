<?php

namespace App\Http\Requests;

use App\Models\LeaveType;
use App\Services\LeaveService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreLeaveRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->employee !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'leave_type_id' => [
                'required',
                'integer',
                Rule::exists('leave_types', 'id')->where('is_active', true),
            ],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:1000'],
        ];
    }

    /**
     * Validate leave duration, quota, and overlap against application state.
     *
     * @return array<int, \Closure>
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->hasAny(['leave_type_id', 'start_date', 'end_date'])) {
                    return;
                }

                /** @var LeaveService $leaveService */
                $leaveService = app(LeaveService::class);

                $employee = $this->user()->employee;
                $start = $this->date('start_date');
                $end = $this->date('end_date');

                $days = $leaveService->workingDays($start, $end);

                if ($days < 1) {
                    $validator->errors()->add('end_date', __('Rentang tanggal tidak berisi hari kerja.'));

                    return;
                }

                if ($leaveService->hasOverlap($employee, $start->toDateString(), $end->toDateString())) {
                    $validator->errors()->add('end_date', __('Terdapat pengajuan cuti yang bertabrakan pada rentang tersebut.'));

                    return;
                }

                $leaveType = LeaveType::find($this->integer('leave_type_id'));

                if ($leaveType->quota_days > 0 && $leaveService->availableQuota($employee, $leaveType) < $days) {
                    $validator->errors()->add('leave_type_id', __('Sisa kuota cuti tidak mencukupi.'));
                }
            },
        ];
    }
}
