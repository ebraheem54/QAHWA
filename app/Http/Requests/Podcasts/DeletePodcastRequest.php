<?php

namespace App\Http\Requests\Podcasts;

use Illuminate\Foundation\Http\FormRequest;

class DeletePodcastRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $podcast = $this->route('podcast'); // Route-model-bound Podcast
        return $podcast && auth()->id() === $podcast->post->user_id;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
             'podcast' => 'exists:podcasts,id'
        ];
    }
}