<?php
namespace App\Http\Requests\Chat;

use Illuminate\Foundation\Http\FormRequest;

class AddGroupParticipantRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {   
        $chat = $this->route('chat');
        $user=request()->user();
        return $chat->type ==='group' && $chat->participants()->where('user_id',$user->id)->exists();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
           
            'users' => 'required|array',
            'users.*' => 'exists:users,id',
        ];
    }


    public function messages(): array
    {
        return [
            'users.*.exists' => 'please try again',
        ];

    }
}