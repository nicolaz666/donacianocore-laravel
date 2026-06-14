<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'unique:users,username'],
            'email' => ['nullable', 'email'],
            'password' => ['required', 'string', 'min:8', 'same:password2'],
            'password2' => ['required', 'string', 'min:8'],
            'first_name' => ['nullable', 'string'],
            'last_name' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'password.same' => 'Las contraseñas no coinciden',
        ];
    }
}
