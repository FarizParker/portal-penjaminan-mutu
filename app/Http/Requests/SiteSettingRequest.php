<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'max:150'],
            'institution_name' => ['required', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'hero_heading' => ['nullable', 'string', 'max:255'],
            'hero_subheading' => ['nullable', 'string', 'max:1000'],
            'welcome_title' => ['nullable', 'string', 'max:255'],
            'welcome_body' => ['nullable', 'string'],
            'welcome_author' => ['nullable', 'string', 'max:150'],
            'welcome_position' => ['nullable', 'string', 'max:150'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
            'history' => ['nullable', 'string'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:150'],
            'office_hours' => ['nullable', 'string', 'max:150'],
        ];
    }
}
