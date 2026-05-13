<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'files'      => ['required', 'array', 'min:1'],
            'files.*'    => ['required', 'file', 'max:20480', 'mimes:jpg,jpeg,png,gif,webp,svg,mp4,mov,avi,pdf,doc,docx,xls,xlsx,ppt,pptx,zip'],
            'alt_text'   => ['nullable', 'string', 'max:255'],
            'category'   => ['nullable', 'string', 'max:100'],
        ];
    }
}
