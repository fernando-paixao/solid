<?php

require_once __DIR__ . '/User.php';
require_once __DIR__ . '/UserRepository.php';
require_once __DIR__ . '/UserValidator.php';
require_once __DIR__ . '/UserNotificationService.php';
require_once __DIR__ . '/UserRegistrationService.php';

echo "<h1>Single Responsibility Principle (SRP) Example</h1>\n";

// Create instances of our services
$userRepository = new UserRepository();
$userValidator = new UserValidator();
$notificationService = new UserNotificationService();
$registrationService = new UserRegistrationService(
    $userRepository,
    $userValidator,
    $notificationService
);

echo "<h2>Attempting to register a valid user:</h2>\n";
$result = $registrationService->registerUser("John Doe", "john@example.com", "password123");
if ($result['success']) {
    echo "SUCCESS: " . $result['message'] . "<br>\n";
    echo "User ID: " . $result['user_id'] . "<br>\n";
} else {
    echo "ERROR: " . implode(", ", $result['errors']) . "<br>\n";
}

echo "<h2>Attempting to register a user with invalid email:</h2>\n";
$result = $registrationService->registerUser("Jane Doe", "invalid-email", "pass");
if ($result['success']) {
    echo "SUCCESS: " . $result['message'] . "<br>\n";
    echo "User ID: " . $result['user_id'] . "<br>\n";
} else {
    echo "ERROR: " . implode(", ", $result['errors']) . "<br>\n";
}

echo "<h2>Attempting to register a duplicate user:</h2>\n";
$result = $registrationService->registerUser("John Doe", "john@example.com", "password123");
if ($result['success']) {
    echo "SUCCESS: " . $result['message'] . "<br>\n";
    echo "User ID: " . $result['user_id'] . "<br>\n";
} else {
    echo "ERROR: " . implode(", ", $result['errors']) . "<br>\n";
}

echo "<h2>Displaying all registered users:</h2>\n";
$allUsers = $userRepository->findAll();
if (empty($allUsers)) {
    echo "No users registered yet.<br>\n";
} else {
    foreach ($allUsers as $user) {
        echo "ID: " . $user['id'] . " - Name: " . $user['name'] . " - Email: " . $user['email'] . "<br>\n";
    }
}

echo "<h2>Demonstrating SRP:</h2>\n";
echo "<p>Each class has a single, well-defined responsibility:</p>\n";
echo "<ul>\n";
echo "<li><strong>User:</strong> Represents user data</li>\n";
echo "<li><strong>UserRepository:</strong> Handles data persistence</li>\n";
echo "<li><strong>UserValidator:</strong> Handles validation logic</li>\n";
echo "<li><strong>UserNotificationService:</strong> Handles sending notifications</li>\n";
echo "<li><strong>UserRegistrationService:</strong> Coordinates the registration process</li>\n";
echo "</ul>\n";
echo "<p>If we need to change how validation works, we only modify UserValidator.</p>\n";
echo "<p>If we need to change how users are stored, we only modify UserRepository.</p>\n";
echo "<p>This makes the code more maintainable and easier to test.</p>\n";