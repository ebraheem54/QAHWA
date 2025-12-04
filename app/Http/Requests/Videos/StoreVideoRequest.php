<?php

namespace App\Http\Requests\Videos;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreVideoRequest extends FormRequest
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
        return [
            'title' => 'required|string',
            'description' => 'sometimes|string',
            'video' => 'required|file|mimes:mp4,mov,avi|max:204800',
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:categories,id',  
        ];
    }
}