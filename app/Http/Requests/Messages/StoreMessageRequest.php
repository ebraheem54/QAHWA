<?php

namespace App\Http\Requests\Messages;

use Illuminate\Foundation\Http\FormRequest;

class StoreMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
         //   'message_type' => ['required', 'in:text,image,video,audio,file'],
            'reply_to' => ['nullable', 'exists:messages,id'],
            'is_forwarded' => ['nullable', 'boolean'],
        ];


        return match ($this->input('message_type', 'text')) {
            'text' => array_merge($rules, [
                'content' => ['required', 'string', 'max:5000'],
            ]),
            'image' => array_merge($rules, [

                'file' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:10240'], // 10MB  
                'content' => ['nullable', 'string', 'max:1000'],
            ]),
            'video' => array_merge($rules, [

                'file' => ['file', 'mimes:mp4,avi,mov,wmv', 'max:51200'], // 50MB  
                'content' => ['nullable', 'string', 'max:1000'],
            ]),
            'audio' => array_merge($rules, [
                'file' => ['file', 'mimes:mp3,wav,ogg', 'max:20480'], // 20MB
                'content' => ['nullable', 'string', 'max:1000'],
            ]),
            'file' => array_merge($rules, [

                'file' => ['file', 'max:20480'], // 20MB  
                'content' => ['nullable', 'string', 'max:1000'],
            ]),
            default => array_merge($rules, [
                'content' => ['required', 'string', 'max:5000'],
            ]),
        };
    }
}
