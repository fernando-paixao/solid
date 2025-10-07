<?php

require_once __DIR__ . '/NotificationInterface.php';

/**
 * EmailNotification - Concrete implementation of NotificationInterface for email
 * This is a low-level module that depends on the abstraction
 */
class EmailNotification implements NotificationInterface
{
    public function send(string $to, string $subject, string $message): bool
    {
        // In a real application, this would send an actual email
        echo "Sending email to: $to\n";
        echo "Subject: $subject\n";
        echo "Message: $message\n";
        
        return true; // Simulate successful email sending
    }
}