<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDriverRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasRole(['admin', 'supervisor']) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $driver = $this->route('driver');

        return [
            'employee_no' => ['required', 'string', 'max:30', Rule::unique('drivers')->ignore($driver)],
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('drivers')->ignore($driver)],
            'license_number' => ['required', 'string', 'max:80', Rule::unique('drivers')->ignore($driver)],
            'license_class' => ['required', 'string', 'max:30'],
            'license_expires_at' => ['required', 'date', 'after:today'],
            'availability_status' => ['required', Rule::in(['available', 'assigned', 'on_leave', 'suspended'])],
            'years_experience' => ['required', 'integer', 'min:0', 'max:60'],
            'address' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
