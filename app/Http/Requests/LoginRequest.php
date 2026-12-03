<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // 'email' => 'required|email',
            // 'nik' => 'required|string',
            'username' => 'required|string',
            // 'password' => 'required|min:6',
            'password' => 'required',
            'admin' => 'boolean|required',
            'captcha' => 'required|captcha',
        ];
    }

    public function messages(): array
    {
        return [
            'captcha.required' => 'Captcha wajib diisi.',
            'captcha.captcha' => 'Maaf, Captcha yang Anda masukkan salah. Silakan coba lagi.',
        ];
    }
}
