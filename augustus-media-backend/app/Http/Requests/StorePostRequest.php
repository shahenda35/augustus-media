<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:posts,slug',
            'short_description' => 'required|string',
            'content' => $this->input('status') === 'published' ? 'required|string' : 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date'
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a title for your post.',
            'short_description.required' => 'Please enter a short description for your post.',
            'content.required' => 'Content is required when publishing a post.',
            'status.required' => 'Please select a status for your post.',
            'status.in' => 'Status must be either draft or published.',
        ];
    }
}
