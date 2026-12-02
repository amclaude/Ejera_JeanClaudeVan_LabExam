<?php

declare(strict_types=1);

namespace App\Validators;

final class LoginValidator extends Validator
{
    public function validate(array $input): bool
    {
        $this->errors = [];

        $email = $this->clean($input['email'] ?? '');
        $password = is_string($input['password'] ?? null) ? $input['password'] : '';

        $this->checkEmail($email);

        if ($password === '') {
            $this->addError('password', 'Password is required.');
        }

        return $this->errors === [];
    }
}
