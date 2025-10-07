# Single Responsibility Principle (SRP)

The Single Responsibility Principle states that a class should have only one reason to change, meaning that a class should have only one job or responsibility.

## The Problem

In many applications, classes tend to accumulate multiple responsibilities over time. For example, a User class might handle user data, validation, database operations, and email notifications. When this happens, the class becomes complex, difficult to maintain, and prone to bugs.

## The Solution

In the good example, we separate the responsibilities into different classes:
- `User.php` - Represents a user entity with basic properties
- `UserValidator.php` - Handles validation of user data
- `UserRepository.php` - Manages user data persistence
- `UserNotificationService.php` - Handles sending notifications to users
- `UserRegistrationService.php` - Coordinates the user registration process

Each class has a single, well-defined responsibility, making the system more modular and easier to maintain.

## Key Benefits

1. **Maintainability**: Changes to one aspect of the system only affect one class
2. **Testability**: Each class can be tested independently
3. **Reusability**: Classes with single responsibilities are more likely to be reusable
4. **Clarity**: The purpose of each class is clear and well-defined
5. **Reduced Coupling**: Classes are less dependent on each other