<?php

namespace App\Http\Requests;

use App\Enums\PayrollStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePayrollRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'basic_salary' => ['required', 'numeric', 'min:0'],
            'total_allowance' => ['required', 'numeric', 'min:0'],
            'total_deduction' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::enum(PayrollStatus::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'basic_salary.required' => 'Gaji pokok wajib diisi.',
            'basic_salary.min' => 'Gaji pokok tidak boleh negatif.',
            'total_allowance.min' => 'Tunjangan tidak boleh negatif.',
            'total_deduction.min' => 'Potongan tidak boleh negatif.',
        ];
    }
}
