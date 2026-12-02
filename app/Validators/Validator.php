<?php

declare(strict_types=1);

namespace App\Validators;

abstract class Validator
{
    /** @var array<string, string> */
    protected array $errors = [];

    /**
     * @param array<string, mixed> $input
     */
    abstract public function validate(array $input): bool;

    /**
     * @return array<string, string>
     */
    public function errors(): array
    {
        return $this->errors;
    }

    public function error(string $field): ?string
    {
        return $this->errors[$field] ?? null;
    }

    protected function addError(string $field, string $message): void
    {
        $this->errors[$field] ??= $message;
    }

    protected function clean(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }

    protected function checkEmail(string $email): void
    {
        if ($email === '') {
            $this->addError('email', 'Email is required.');
        } elseif (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->addError('email', 'Enter a valid email address.');
        }
    }
}
