<?php

require_once __DIR__ . '/EmailNotification.php';
require_once __DIR__ . '/SmsNotification.php';

/**
 * BadUserService - This violates DIP because it depends on concrete implementations
 * Instead of depending on abstractions, this class is tightly coupled to EmailNotification
 */
class BadUserService
{
    private EmailNotification $emailService; // Direct dependency on concrete class

    public function __construct()
    {
        $this->emailService = new EmailNotification(); // Hardcoded dependency
    }

    public function notifyUser(string $email, string $name): bool
    {
        return $this->emailService->send(
            $email,
            "Welcome $name!",
            "Welcome to our platform, $name. We're glad to have you!"
        );
    }

    // If we wanted to add SMS support, we'd need to modify this class
    // This violates the Open/Closed Principle too
    public function notifyUserSms(string $phone, string $name): bool
    {
        $smsService = new SmsNotification(); // Another hardcoded dependency
        return $smsService->send(
            $phone,
            "Welcome $name!",
            "Welcome to our platform, $name. We're glad to have you!"
        );
    }
}

echo "=== DIP Bad Example (Violates Dependency Inversion Principle) ===\n";

$badUserService = new BadUserService();
$badUserService->notifyUser("user@example.com", "John Doe");