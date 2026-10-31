<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AttributeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'name' => ['required', 'array'],

            'name.en' => [
                'required',
                'string',
                'max:255',
            ],

            'name.ar' => [
                'required',
                'string',
                'max:255',
            ],

            'values' => [
                'required',
                'array',
                'min:1',
            ],

            'values.*.en' => [
                'required',
                'string',
                'max:255',
            ],

            'values.*.ar' => [
                'required',
                'string',
                'max:255',
            ],

        ];
    }
}
