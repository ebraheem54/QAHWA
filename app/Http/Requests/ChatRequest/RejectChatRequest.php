<?php

namespace App\Http\Requests\ChatRequest;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;

class RejectChatRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
         $chatRequest = $this->route('chatRequest'); // Route Model Binding
          return  $chatRequest->receiver_id === auth()->id();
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