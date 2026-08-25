<?php

namespace App\Http\Requests;

use App\Interfaces\RequestData\LoginData;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class LoginRequest extends FormRequest implements LoginData
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => 'required|email',
            'password' => 'required|string',
        ];
    }

    #[Override]
    public function getEmail(): string
    {
        return $this->input('email');
    }

    #[Override]
    public function getRequestPassword(): string
    {
        return $this->input('password');
    }
}
