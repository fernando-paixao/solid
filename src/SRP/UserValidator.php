<?php

require_once __DIR__ . '/User.php';

/**
 * UserValidator class - handles validation of user data
 * This class has a single responsibility: to validate user information
 */
class UserValidator
{
    public function validate(User $user): array
    {
        $errors = [];

        if (empty($user->getName())) {
            $errors[] = "Name is required";
        }

        if (empty($user->getEmail())) {
            $errors[] = "Email is required";
        } elseif (!$this->isValidEmail($user->getEmail())) {
            $errors[] = "Email format is invalid";
        }

        if (strlen($user->getPassword()) < 6) {
            $errors[] = "Password must be at least 6 characters long";
        }

        return $errors;
    }

    private function isValidEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}