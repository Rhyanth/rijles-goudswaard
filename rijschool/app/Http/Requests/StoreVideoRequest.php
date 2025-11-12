<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVideoRequest extends FormRequest
{
    // Alleen geauthenticeerde gebruikers mogen dit doen
    public function authorize()
    {
        return auth()->check();
    }

    // Validatieregels
    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'youtube_url' => [
                'required',
                'url',
                'regex:/^(https?\:\/\/)?(www\.youtube\.com|youtu\.?be)\/.+$/'
            ],
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Titel is verplicht.',
            'youtube_url.required' => 'YouTube URL is verplicht.',
            'youtube_url.url' => 'Voer een geldige URL in.',
            'youtube_url.regex' => 'Voer een geldige YouTube link in.',
        ];
    }
}
