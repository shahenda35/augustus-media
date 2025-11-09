<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $postId = $this->route('post')?->id;

        return [
            'title' => 'sometimes|required|string|max:255',
            'slug' => ['nullable','string','max:255', Rule::unique('posts','slug')->ignore($postId)],
            'short_description' => 'sometimes|required|string',
            'content' => $this->input('status') === 'published' ? 'sometimes|required|string' : 'sometimes|nullable|string',
            'image' => 'nullable|image|max:2048',
            'status' => 'sometimes|required|in:draft,published',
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
