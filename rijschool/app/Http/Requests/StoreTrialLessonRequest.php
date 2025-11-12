<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTrialLessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $minDate = now()->subYears(16)->subMonths(6)->toDateString(); // 16,5 jaar geleden

        return [
            'first_name'      => 'required|string|max:100',
            'last_name'       => 'required|string|max:100',
            'email'           => 'required|email|max:150',
            'phone'           => 'required|string|max:50',
            'birth_date'      => "required|date|before_or_equal:$minDate",
            'preferred_date'  => 'required|date|after:today',
            'notes'           => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'birth_date.before_or_equal' => 'Je moet minimaal 16,5 jaar oud zijn om een proefles te boeken.',
        ];
    }
}
