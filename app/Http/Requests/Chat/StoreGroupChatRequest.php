<?php

namespace App\Http\Requests\Chat;

use Illuminate\Foundation\Http\FormRequest;

class StoreGroupChatRequest extends FormRequest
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
            'name' => 'required|string',
            'users' => 'required|array',    
            'users.*' => 'exists:users,id',
            'image' => 'nullable|image',
            'description' => 'nullable|string',
        ];
    }

   public function messages(): array
    { 
        return [
            'users.*.exists' => 'please try again',//more secure,prevent any one to know user if exists in our db
        ];

    }
    
}