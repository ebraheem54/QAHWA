<?php

namespace App\Http\Requests\Podcasts;

use Illuminate\Foundation\Http\FormRequest;

class StorePodcastRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'description' => 'nullable|string',
            'audio' => 'required|file|mimes:mp3,wav,ogg,aac|max:204800',
            'image_url' => 'nullable|file|mimes:png,jpg|max:5120',
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:categories,id',  
        ];
    }
}