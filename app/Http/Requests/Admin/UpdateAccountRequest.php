<?php

namespace App\Http\Requests\Admin;

use App\Models\User;

class UpdateAccountRequest extends StoreUserRequest
{
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'current_password' => ['required', 'string', 'current_password'],
        ];
    }

    protected function managedUser(): ?User
    {
        return $this->user();
    }
}
