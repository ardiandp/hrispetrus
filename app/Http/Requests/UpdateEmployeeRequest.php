<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $employee = $this->route('employee');
        $userRule = $employee->user_id
            ? ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($employee->user_id)]
            : ['nullable', 'email', 'max:255', 'unique:users,email', 'required_with:password'];

        return [
            'nik' => ['required', 'string', 'max:50', Rule::unique('employees', 'nik')->ignore($employee)],
            'full_name' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', 'string', Rule::in(['Laki-laki', 'Perempuan'])],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'mobile_phone' => ['nullable', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'division_id' => ['nullable', 'exists:divisions,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'sub_department_id' => ['nullable', 'exists:sub_departments,id'],
            'position_id' => ['nullable', 'exists:positions,id'],
            'manager_id' => ['nullable', 'exists:employees,id'],
            'shift_id' => ['nullable', 'exists:shifts,id'],
            'join_date' => ['nullable', 'date'],
            'resignation_date' => ['nullable', 'date', 'after_or_equal:join_date'],
            'is_active' => ['sometimes', 'boolean'],
            'email' => $userRule,
            'password' => ['nullable', 'string', 'min:8', 'required_with:email'],
            'role_id' => ['nullable', 'exists:roles,id'],
        ];
    }
}
