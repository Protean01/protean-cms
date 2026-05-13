<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StorePageSectionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'section_type' => ['required', 'string', 'max:50'],
            'title'        => ['nullable', 'string', 'max:200'],
            'subtitle'     => ['nullable', 'string', 'max:500'],
            'settings'     => ['nullable', 'array'],
            'status'       => ['required', 'in:active,inactive'],
        ];
    }
}
