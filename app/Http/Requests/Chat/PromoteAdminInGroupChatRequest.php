<?php
namespace App\Http\Requests\Chat;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class PromoteAdminInGroupChatRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $chat = $this->route('chat');

     $isAdminParticipant = $chat->participants()
        ->where('user_id', auth()->id())
        ->where('is_admin', true)
        ->exists(); 
        
    return $chat->type === 'group' && $isAdminParticipant;
   }


    public function failedAuthorization()
    {  
       $chat = $this->route('chat');
        $message = $chat->type !== 'group'
                 ? 'You cannot promote admins in a private chat.'
                 : 'You do not have permission to promote an admin in this group chat.';

        throw new AuthorizationException($message);
    }
    
    
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
         ]; 
    }
}