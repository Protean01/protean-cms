<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreSectionItemRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'         => ['nullable', 'string', 'max:200'],
            'subtitle'      => ['nullable', 'string', 'max:500'],
            'body'          => ['nullable', 'string'],
            'image'         => ['nullable', 'file', 'image', 'max:4096'],
            'video_url'     => ['nullable', 'string', 'max:500'],
            'download_url'  => ['nullable', 'string', 'max:500'],
            'external_url'  => ['nullable', 'string', 'max:500'],
            'button_label'  => ['nullable', 'string', 'max:100'],
            'popup_content' => ['nullable', 'string'],
            'popup_type'    => ['nullable', 'in:text,image,video'],
            'image_path'    => ['nullable', 'string', 'max:500'],
            'clear_image'   => ['nullable', 'boolean'],
            'settings'      => ['nullable', 'array'],
            'status'        => ['required', 'in:active,inactive'],
        ];
    }
}
