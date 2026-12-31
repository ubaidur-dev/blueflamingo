<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BlogCategoryUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->route('blog_category');

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('blog_categories')->ignore($categoryId)],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('blog_categories')->ignore($categoryId)],
        ];
    }
}
