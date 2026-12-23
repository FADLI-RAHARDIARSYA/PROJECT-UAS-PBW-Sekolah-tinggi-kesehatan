<?php

namespace App\Http\Requests;

use App\Models\PracticeSite;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdatePracticeSiteRequest extends FormRequest
{
    public function authorize(): bool
    {
        $site = $this->route('practice_site');

        return $site instanceof PracticeSite && ($this->user()?->can('update', $site) ?? false);
    }

    protected function prepareForValidation(): void
    {
        if (blank($this->input('slug')) && filled($this->input('name'))) {
            $this->merge(['slug' => Str::slug((string) $this->input('name'))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $site = $this->route('practice_site');
        $siteId = $site instanceof PracticeSite ? $site->id : $site;

        return [
            'study_program_id' => ['required', 'integer', 'exists:study_programs,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('practice_sites', 'slug')->ignore($siteId)],
            'type' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'contact' => ['required', 'string', 'max:100'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100000'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
