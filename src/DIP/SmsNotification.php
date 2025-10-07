<?php

require_once __DIR__ . '/NotificationInterface.php';

/**
 * SmsNotification - Concrete implementation of NotificationInterface for SMS
 * This is another low-level module that depends on the abstraction
 */
class SmsNotification implements NotificationInterface
{
    public function send(string $to, string $subject, string $message): bool
    {
        // In a real application, this would send an actual SMS
        echo "Sending SMS to: $to\n";
        echo "Message: $subject - $message\n"; // SMS typically doesn't have subject
        
        return true; // Simulate successful SMS sending
    }
}