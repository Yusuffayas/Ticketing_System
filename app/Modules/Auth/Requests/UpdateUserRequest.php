<?php

namespace App\Modules\Auth\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', Rule::unique('users')->ignore($this->route('user'))],
            'password'   => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_active'  => ['boolean'],
            'role_ids'   => ['array'],
            'role_ids.*' => ['exists:roles,id'],
            'group_ids'  => ['array'],
            'group_ids.*' => ['exists:user_groups,id'],
        ];
    }
}
