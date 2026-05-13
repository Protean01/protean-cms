<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWebsiteRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'max:200'],
            'logo'         => ['nullable', 'file', 'image', 'max:2048'],
            'favicon'      => ['nullable', 'file', 'image', 'max:512'],
            'status'       => ['required', 'in:active,inactive'],
            'contact_info' => ['nullable', 'array'],
            'seo_defaults' => ['nullable', 'array'],
        ];
    }
}
