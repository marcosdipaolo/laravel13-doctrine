<?php

namespace App\Http\Requests;

use App\Interfaces\RequestData\CreateClientData;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateClientRequest extends FormRequest implements CreateClientData
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => 'required|uuid',
            'type' => 'required|string|in:business,retail',
        ];
    }

    public function getUserId(): int
    {
        return $this->input('user_id');
    }

    public function getType(): string
    {
        return $this->input('type');
    }
}
