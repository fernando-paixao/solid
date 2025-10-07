<?php

require_once __DIR__ . '/User.php';

/**
 * UserRepository class - handles database operations for User entities
 * This class has a single responsibility: to manage user data persistence
 */
class UserRepository
{
    private array $users = [];
    private int $nextId = 1;

    public function save(User $user): int
    {
        $id = $this->nextId++;
        $this->users[$id] = [
            'id' => $id,
            'name' => $user->getName(),
            'email' => $user->getEmail(),
            'password' => $user->getPassword()
        ];
        return $id;
    }

    public function findById(int $id): ?array
    {
        return $this->users[$id] ?? null;
    }

    public function findAll(): array
    {
        return array_values($this->users);
    }

    public function findByEmail(string $email): ?array
    {
        foreach ($this->users as $user) {
            if ($user['email'] === $email) {
                return $user;
            }
        }
        return null;
    }
}