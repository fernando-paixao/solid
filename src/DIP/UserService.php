<?php

require_once __DIR__ . '/NotificationInterface.php';

/**
 * UserService - High-level module that depends on the NotificationInterface abstraction
 * This demonstrates the Dependency Inversion Principle by depending on abstractions
 * rather than concrete implementations
 */
class UserService
{
    private NotificationInterface $notificationService;

    public function __construct(NotificationInterface $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function notifyUser(string $email, string $name): bool
    {
        return $this->notificationService->send(
            $email,
            "Welcome $name!",
            "Welcome to our platform, $name. We're glad to have you!"
        );
    }

    public function sendPasswordReset(string $email, string $resetLink): bool
    {
        return $this->notificationService->send(
            $email,
            "Password Reset",
            "Click here to reset your password: $resetLink"
        );
    }

    // Method to change notification service at runtime
    public function setNotificationService(NotificationInterface $notificationService): void
    {
        $this->notificationService = $notificationService;
    }
}