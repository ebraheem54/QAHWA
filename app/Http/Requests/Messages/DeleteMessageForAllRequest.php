<?php

namespace App\Http\Requests\Messages;

use Illuminate\Foundation\Http\FormRequest;

class DeleteMessageForAllRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {   $chat = $this->route('chat');
        $message =$this->route('message');
      $userId = auth()->id();
      
      $isParticipant = $chat->participants()->where('user_id', $userId)->exists();
        $isYourMessage =$message->sender->id ===auth()->id();
        $alreadyDeletedLocally = $message->deletedBy()->where('user_id', $userId)->exists();

    return $isParticipant && $isYourMessage && !$alreadyDeletedLocally;//if user delete message from chat he can't delete from all
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
        ];
    }
}