<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BlogTagUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $tagId = $this->route('blog_tag');

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('blog_tags')->ignore($tagId)],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('blog_tags')->ignore($tagId)],
        ];
    }
}
