<?php

namespace App\Http\Requests\interactions;

use Illuminate\Foundation\Http\FormRequest;

class ReactionRequest extends FormRequest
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
            'reaction_type'=>['required','string','in:like,dislike,lovely,angrly,funny,support'],
        ];
    }

    public function messages(): array
    {
        return [
            'reaction_type' => 'reaction type is required',
        ];

    }
}