<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSchoolRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $schoolId = $this->route('school') ? $this->route('school')->id : null;

        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:schools,code,' . $schoolId,
            'address' => 'nullable|string',
            'principal_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ];
    }
}
