<?php

namespace App\Http\Requests\AuthRequest;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
                
                'first_name' => ['required', 'string', 'max:40'],
                'last_name' => ['required', 'string', 'max:40'],
                'birth' => ['required', 'date_format:Y-m-d', 'before:today', 'after_or_equal:1940-01-01'],
                'email' => ['required', 'email', 'unique:users,email'],
                'password' => ['required', 'string', 'min:8', 'max:16', 'confirmed', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/'],
                'bio' => ['nullable', 'string', 'max:400'],
                'profile_photo' => ['nullable', 'file', 'mimes:jpeg,png,jpg,gif', 'max:5120'],

             ];
    }


    public function messages(): array
    {
        return [
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Email format is invalid.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'Password is required.',
            'password.confirmed' => 'Password confirmation does not match.',
            'password.regex' => 'Password must contain at least one lowercase letter, one uppercase letter, and one number.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.max' => 'Password must not exceed 16 characters.',
            'birth.date' => 'Birth date must be a valid date.',
            'profile_photo.max' => 'Profile photo size must not exceed 5MB.',
            'bio.max' => 'Bio must not exceed 400 characters.',
            'profile_photo.mimes' => 'Invalid profile photo format.',
            'birth.date' => 'The birth date must be a valid date.',
            'birth.before' => 'The birth date must be before today.',
            'birth.date_format' => 'The birth date must be in the format YYYY-MM-DD.',
            'birth.required' => 'birth is required.',

        ];
    }
}