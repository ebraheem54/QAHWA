<?php

namespace App\Http\Requests\Messages;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMessageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $chat = $this->route('chat');
        $message = $this->route('message');
       $userId =auth()->id();
       
        $isParticipant = $chat->participants()->where('user_id',$userId )->exists();
         $isYourMessage = $message->sender->id === $userId;   
      $alreadyDeletedLocally = $message->deletedBy()->where('user_id', $userId)->exists();

         return  $isParticipant && $isYourMessage && !$alreadyDeletedLocally  ;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
      $rules = [
            'message_type' => ['sometimes', 'in:text,image,video,audio,file'],
            'reply_to' => ['sometimes', 'nullable', 'exists:messages,id'],
            'is_forwarded' => ['sometimes', 'boolean'],
        ];

        return match ($this->input('message_type', 'text')) {
            'text' => array_merge($rules, [
                'content' => ['sometimes', 'required', 'string', 'max:5000'],
            ]),
            'image' => array_merge($rules, [
                'file' => ['sometimes', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:10240'], // 10MB
                'content' => ['sometimes', 'nullable', 'string', 'max:1000'],
            ]),
            'video' => array_merge($rules, [
                'file' => ['sometimes', 'file', 'mimes:mp4,avi,mov,wmv', 'max:51200'], // 50MB
                'content' => ['sometimes', 'nullable', 'string', 'max:1000'],
            ]),
            'audio' => array_merge($rules, [
                'file' => ['sometimes', 'file', 'mimes:mp3,wav,ogg', 'max:20480'], // 20MB
                'content' => ['sometimes', 'nullable', 'string', 'max:1000'],
            ]),
            'file' => array_merge($rules, [
                'file' => ['sometimes', 'file', 'max:20480'], // 20MB
                'content' => ['sometimes', 'nullable', 'string', 'max:1000'],
            ]),
            default => array_merge($rules, [
                'content' => ['sometimes', 'required', 'string', 'max:5000'],
            ]),
        };
    }
}