<?php

require_once __DIR__ . '/UserService.php';
require_once __DIR__ . '/EmailNotification.php';
require_once __DIR__ . '/SmsNotification.php';

echo "=== DIP Good Example (Follows Dependency Inversion Principle) ===\n";

// Using Email notification
echo "\n--- Using Email Notification ---\n";
$emailNotification = new EmailNotification();
$userService = new UserService($emailNotification);
$userService->notifyUser("user@example.com", "John Doe");

// Using SMS notification - no changes needed to UserService!
echo "\n--- Using SMS Notification ---\n";
$smsNotification = new SmsNotification();
$userService->setNotificationService($smsNotification);
$userService->notifyUser("+1234567890", "John Doe");

// We can even switch back to email
echo "\n--- Switching back to Email Notification ---\n";
$userService->setNotificationService($emailNotification);
$userService->sendPasswordReset("user@example.com", "https://example.com/reset/12345");

echo "\n=== Benefits of DIP Implementation ===\n";
echo "1. UserService doesn't need to be modified when adding new notification types\n";
echo "2. Easy to swap implementations at runtime\n";
echo "3. High-level modules depend on abstractions, not concrete implementations\n";
echo "4. Low-level modules implement abstractions\n";
echo "5. Both high and low-level modules depend on the same abstraction\n";