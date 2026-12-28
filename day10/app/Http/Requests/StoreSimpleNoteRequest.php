<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSimpleNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|min:3|max:255',
            'description' => 'required|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a note title.',
            'title.min' => 'Title must be at least 3 characters.',
            'title.max' => 'Title cannot exceed 255 characters.',

            'description.required' => 'Please enter a description.',
            'description.max' => 'Description cannot exceed 1000 characters.',
        ];
    }
}
