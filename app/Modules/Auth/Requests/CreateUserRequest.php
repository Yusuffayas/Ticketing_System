<?php

namespace App\Modules\Auth\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization handled by middleware
    }

    public function rules(): array
    {
        return [
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'email', 'unique:users,email'],
            'password'              => ['required', 'string', 'min:8', 'confirmed'],
            'is_active'             => ['boolean'],
            'force_password_change' => ['boolean'],
            'role_ids'              => ['array'],
            'role_ids.*'            => ['exists:roles,id'],
            'group_ids'             => ['array'],
            'group_ids.*'           => ['exists:user_groups,id'],
        ];
    }
}
