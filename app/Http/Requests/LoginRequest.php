<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ];
    }

    /** Isian yang mengandung "@" dicocokkan sebagai email, selain itu sebagai username. */
    public function credentials(): array
    {
        $login = $this->validated('username');

        return [
            str_contains($login, '@') ? 'email' : 'username' => $login,
            'password' => $this->validated('password'),
        ];
    }
}
