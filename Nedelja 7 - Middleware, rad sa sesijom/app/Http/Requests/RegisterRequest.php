<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "first_name" => "required|min:3|max:20|string",
            "last_name" => "required|min:3|max:20|string",
            "email" => "required|email|unique:users",
            "password" => "required|min:3|max:20|string",
            "password_confirmation" => "confirmed:password",
            "username" => "required|min:3|max:20|string|unique:users|regex:/^[A-Za-z0-9]+(?:[ _-][A-Za-z0-9]+)*$/",
        ];
    }

    public function messages(): array {
        return  [
            "first_name.required" => "Ime je obavezno.",
        ];
    }
}
