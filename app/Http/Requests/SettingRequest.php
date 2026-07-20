<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [

            // Translatable fields
            'site_name' => [
                'required',
                'array',
            ],

            'site_name.en' => [
                'required',
                'string',
                'max:255',
            ],

            'site_name.ar' => [
                'required',
                'string',
                'max:255',
            ],


            'site_desc' => [
                'required',
                'array',
            ],

            'site_desc.en' => [
                'required',
                'string',
            ],

            'site_desc.ar' => [
                'required',
                'string',
            ],


            'site_address' => [
                'nullable',
                'array',
            ],

            'site_address.en' => [
                'nullable',
                'string',
                'max:255',
            ],

            'site_address.ar' => [
                'nullable',
                'string',
                'max:255',
            ],


            'meta_desc' => [
                'nullable',
                'array',
            ],

            'meta_desc.en' => [
                'nullable',
                'string',
            ],

            'meta_desc.ar' => [
                'nullable',
                'string',
            ],


            'site_copyright' => [
                'nullable',
                'array',
            ],

            'site_copyright.en' => [
                'nullable',
                'string',
            ],

            'site_copyright.ar' => [
                'nullable',
                'string',
            ],



            // Contact
            'site_phone' => [
                'nullable',
                'string',
                'max:50',
            ],

            'site_email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'email_support' => [
                'nullable',
                'email',
                'max:255',
            ],



            // Social media
            'facebook' => [
                'nullable',
                'url',
            ],

            'instagram' => [
                'nullable',
                'url',
            ],

            'youtube' => [
                'nullable',
                'url',
            ],

            'github' => [
                'nullable',
                'url',
            ],

            'linkedin' => [
                'nullable',
                'url',
            ],



            // Images
            'logo' => [
                'nullable',
                'image',
                'mimes:png,jpg,jpeg,svg,webp',
                'max:2048',
            ],

            'favicon' => [
                'nullable',
                'image',
                'mimes:png,jpg,jpeg,ico,svg,webp',
                'max:1024',
            ],


            'promotion_video_url' => [
                'nullable',
                'url',
            ],
        ];
    }
}
