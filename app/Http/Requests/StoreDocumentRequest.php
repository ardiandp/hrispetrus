<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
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
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:191'],
            'category' => ['nullable', 'string', 'max:191'],
            'file' => ['required', 'file', 'mimes:txt,csv,md,pdf', 'max:10240'],
            'access_role_id' => ['nullable', 'integer', 'exists:roles,id'],
        ];
    }
}
