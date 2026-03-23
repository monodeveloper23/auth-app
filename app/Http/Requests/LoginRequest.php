<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    // anyone can send this. guest middleware checks the page.
    public function authorize(): bool
    {
        return true;
    }

    // rules for login form.
    public function rules(): array
    {
        return [
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8',
            'remember' => 'nullable|boolean',
        ];
    }

    // clean some values before validation runs.
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->input('email'))),
            'remember' => $this->boolean('remember'),
        ]);
    }
}
