<?php

declare(strict_types=1);

namespace App\Validators;

final class RegisterValidator extends Validator
{
    public function validate(array $input): bool
    {
        $this->errors = [];

        $name = $this->clean($input['name'] ?? '');
        $email = $this->clean($input['email'] ?? '');
        $password = is_string($input['password'] ?? null) ? $input['password'] : '';
        $confirm = is_string($input['confirm_password'] ?? null) ? $input['confirm_password'] : '';

        $this->checkName($name);
        $this->checkEmail($email);
        $this->checkPassword($password);
        $this->checkConfirm($password, $confirm);

        return $this->errors === [];
    }

    private function checkName(string $name): void
    {
        if ($name === '') {
            $this->addError('name', 'Full name is required.');
        } elseif (mb_strlen($name) < 2 || mb_strlen($name) > 60) {
            $this->addError('name', 'Full name must be 2 to 60 characters.');
        } elseif (!preg_match("/^[\\p{L}][\\p{L} .'-]*$/u", $name)) {
            $this->addError('name', 'Full name has invalid characters.');
        }
    }

    private function checkPassword(string $password): void
    {
        if ($password === '') {
            $this->addError('password', 'Password is required.');
        } elseif (strlen($password) < 8) {
            $this->addError('password', 'Password must be at least 8 characters.');
        } elseif (strlen($password) > 72) {
            $this->addError('password', 'Password must be 72 characters or fewer.');
        } elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\\d/', $password)) {
            $this->addError('password', 'Password must have a letter and a number.');
        }
    }

    private function checkConfirm(string $password, string $confirm): void
    {
        if ($confirm === '') {
            $this->addError('confirm_password', 'Please confirm your password.');
        } elseif ($password !== $confirm) {
            $this->addError('confirm_password', 'Passwords do not match.');
        }
    }
}
