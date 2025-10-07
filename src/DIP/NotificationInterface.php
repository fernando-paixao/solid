<?php

/**
 * NotificationInterface - Interface for notification services
 * This represents an abstraction that high-level modules can depend on
 */
interface NotificationInterface
{
    public function send(string $to, string $subject, string $message): bool;
}