<?php

namespace App\Http\Requests\Api\V1;

use App\Models\User;
use Illuminate\Contracts\Validation\Validator;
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed:confirm_password',
            'confirm_password' => 'required|string|min:8',
            'image' => 'nullable|file|image|max:2048',
        ];
    }

    public function createUser(): User
    {
        $data = $this->only('name', 'email', 'password');
        $data['password'] = bcrypt($data['password']);
        unset($data['confirm_password']);
        return User::create($data);
    }
}
