<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ForgotPasswordRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'phone'                => 'required|string|exists:users,phone',
            'otp'                  => 'required|string',
            'new_password'         => 'required|string|min:6',
            'new_confirm_password' => 'required|string|same:new_password',
        ];
    }
}
