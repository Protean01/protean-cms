<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePageRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $pageId = $this->route('page')->id;

        return [
            'title'           => ['required', 'string', 'max:200'],
            'slug'            => ['required', 'string', 'max:200', "unique:pages,slug,{$pageId}"],
            'parent_page_id'  => ['nullable', 'exists:pages,id'],
            'template_type'   => ['nullable', 'string', 'max:50'],
            'seo_title'       => ['nullable', 'string', 'max:200'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'seo_image'       => ['nullable', 'string', 'max:500'],
            'status'          => ['required', 'in:draft,published,archived'],
            'published_at'    => ['nullable', 'date'],
            'sort_order'      => ['nullable', 'integer', 'min:0'],
        ];
    }
}
