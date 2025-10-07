<?php

/**
 * UserNotificationService class - handles sending notifications to users
 * This class has a single responsibility: to send notifications
 */
class UserNotificationService
{
    public function sendWelcomeEmail(string $email, string $name): bool
    {
        // In a real application, this would send an actual email
        echo "Email sent to: $email\n";
        echo "Subject: Welcome $name!\n";
        echo "Body: Welcome to our platform, $name. We're glad to have you!\n";
        
        return true; // Simulate successful email sending
    }

    public function sendPasswordResetEmail(string $email, string $resetLink): bool
    {
        // In a real application, this would send an actual email
        echo "Password reset email sent to: $email\n";
        echo "Reset link: $resetLink\n";
        
        return true; // Simulate successful email sending
    }
}