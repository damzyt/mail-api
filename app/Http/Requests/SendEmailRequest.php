<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SendEmailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Pobieramy dostępne klucze z naszego nowego configa
        $validTypes = implode(',', array_keys(config('mail_events')));

        return [
            'email' => 'required|email',
            'type' => 'required|string|in:' . $validTypes,
            'locale' => 'nullable|string|in:pl,en,de',
            'data' => 'nullable|array',
            'user_ip' => 'required|ip',
        ];
    }

    public function messages(): array
    {
        return [
            'type.in' => 'Invalid email type provided.',
        ];
    }
}