<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
            'first_name' =>['sometimes','string','max:40'] ,
            'last_name' => ['sometimes','string','max:40'] ,
            'birth'=>  ['sometimes', 'date', 'before:today','after_or_equal:1940-01-01'],
            'email'=> ['sometimes','email','unique:users,email,' . auth()->id() . ',id'],
            'new_password' => ['sometimes', 'string', 'min:8', 'max:25', 'confirmed', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/'],
            'current_password' => ['required_with:new_password', 'string',  'max:25', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/'],
            'bio' => ['sometimes','string','max:400'] ,
            'profile_photo' =>['nullable','file','mimes:jpeg,png,jpg,gif','max:5120'],

        ];
    }

        public function messages():array
        {
            return [
            'email.email' => 'Invalid email address.',
            'new_password.min' => 'New password must be at least 8 characters.',
            'new_password.max' => 'New password must not exceed 25 characters.',
            'new_password.regex' => 'New password must contain at least one lowercase letter, one uppercase letter, and one number.',
            'new_password.confirmed' => 'Password confirmation does not match.',

            'current_password.required_with' => 'Current password is required when changing the password.',
            'current_password.string' => 'Current password must be a valid string.',
            'current_password.max' => 'Current password must not exceed 25 characters.',
            'current_password.regex' => 'Current password must contain at least one lowercase letter, one uppercase letter, and one number.',


            ];

        }
    }
