# Dependency Inversion Principle (DIP)

The Dependency Inversion Principle is the last of the SOLID principles. It states that:

1. High-level modules should not depend on low-level modules. Both should depend on abstractions.
2. Abstractions should not depend on details. Details should depend on abstractions.

## The Problem

In the bad example (`BadExample.php`), the `BadUserService` class directly depends on the concrete `EmailNotification` class. This creates tight coupling and makes it difficult to change or extend the notification mechanism without modifying the high-level `BadUserService` class.

## The Solution

In the good example (`GoodExample.php`), we create an `NotificationInterface` abstraction that both high-level and low-level modules depend on:

- `UserService` (high-level module) depends on `NotificationInterface`
- `EmailNotification` and `SmsNotification` (low-level modules) implement `NotificationInterface`

This allows us to:
- Switch between different notification implementations at runtime
- Add new notification types without modifying existing code
- Keep high-level and low-level modules decoupled

## Key Benefits

1. **Flexibility**: Easy to swap implementations
2. **Extensibility**: Can add new implementations without changing existing code
3. **Testability**: Can easily mock dependencies for testing
4. **Maintainability**: Changes in one module don't affect others as long as the interface contract is maintained

## Implementation
The DIP implementation can be found in the `src/DIP/` directory and includes:

- `NotificationInterface.php` - The abstraction that both high and low-level modules depend on
- `EmailNotification.php` - A concrete implementation of the notification interface
- `SmsNotification.php` - Another concrete implementation of the notification interface
- `UserService.php` - A high-level module that depends on the abstraction
- `BadExample.php` - Shows how not to implement DIP (tight coupling)
- `GoodExample.php` - Shows proper DIP implementation (loose coupling)
- `index.php` - Entry point to run the examples
- `README.md` - Documentation explaining the DIP concept
- `output.html` - HTML output showing the results