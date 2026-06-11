<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $category = $this->route('category');

        return [
            'name' => ['required', 'array'],
            'name.en' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {

                    $category = $this->route('category');

                    $slug = Str::slug($value);

                    $query = Category::where('slug', $slug);

                    if ($category) {
                        $query->where('id', '!=', $category->id);
                    }

                    if ($query->exists()) {
                        $fail(__('validation.unique', ['attribute' => $attribute]));
                    }
                },
            ],
            'name.ar' => ['required', 'string'],
            'status' => 'required|boolean',
            'parent_id' => [
                            'nullable',
                            'exists:categories,id',
                            Rule::notIn([$category?->id]),
                        ],
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }
}
