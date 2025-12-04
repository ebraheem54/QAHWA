<?php

namespace App\Http\Requests\Chat;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Http\FormRequest;

class RemoveGroupParticipantRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    { 
         $chat = $this->route('chat');
         
         //!just admin can remove member from chat
         return $chat->type === 'group' && $chat->participants()
                                                ->where('user_id', auth()->id())
                                                ->where('is_admin', true)
                                                ->exists();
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

    throw new AuthorizationException('You must be an admin to remove a member from this group.');
}

    /**
     * Get the validation rules that  apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
     public function rules(): array
    {
        return [
           
          ];
    }


 
}   