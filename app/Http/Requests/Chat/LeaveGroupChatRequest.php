<?php

namespace App\Http\Requests\Chat;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;

class LeaveGroupChatRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
      
    public function authorize(): bool
    {   
      $chat = $this->route('chat');
      $isParticipant = $chat->participants()->where('user_id', auth()->id())->exists();

    return $chat->type === 'group' && $isParticipant;
   }

  
    /**
    * custom message when condition is broken from authorize function  
   */  
     protected function failedAuthorization()
    {
     $chat = $this->route('chat');

    if ($chat->type !== 'group') {
        throw new AuthorizationException('You can only remove members from group chats.');
    }

    throw new AuthorizationException('You are not a participant in this chat.');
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