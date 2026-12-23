<?php

namespace App\Http\Requests;

use App\Models\Page;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $page = $this->route('page');

        return $page instanceof Page && ($this->user()?->can('update', $page) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $page = $this->route('page');

        if ($page instanceof Page && $page->slug === Page::SLUG_VISI_MISI) {
            return [
                'title' => ['required', 'string', 'max:255'],
                'vision' => ['required', 'string'],
                'footer' => ['nullable', 'string'],
                'missions' => ['required', 'string'],
            ];
        }

        return [
            'title' => ['required', 'string', 'max:255'],
            'paragraphs' => ['required', 'string'],
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
