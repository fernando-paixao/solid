<?php

require_once __DIR__ . '/User.php';
require_once __DIR__ . '/UserRepository.php';
require_once __DIR__ . '/UserValidator.php';
require_once __DIR__ . '/UserNotificationService.php';

/**
 * UserRegistrationService class - coordinates user registration process
 * This class has a single responsibility: to coordinate the user registration process
 */
class UserRegistrationService
{
    private UserRepository $userRepository;
    private UserValidator $userValidator;
    private UserNotificationService $notificationService;

    public function __construct(
        UserRepository $userRepository,
        UserValidator $userValidator,
        UserNotificationService $notificationService
    ) {
        $this->userRepository = $userRepository;
        $this->userValidator = $userValidator;
        $this->notificationService = $notificationService;
    }

    public function registerUser(string $name, string $email, string $password): array
    {
        $user = new User($name, $email, $password);
        
        // Validate the user
        $validationErrors = $this->userValidator->validate($user);
        if (!empty($validationErrors)) {
            return [
                'success' => false,
                'errors' => $validationErrors
            ];
        }

        // Check if user already exists
        if ($this->userRepository->findByEmail($email)) {
            return [
                'success' => false,
                'errors' => ['A user with this email already exists']
            ];
        }

        // Save the user
        $userId = $this->userRepository->save($user);
        
        // Send welcome email
        $this->notificationService->sendWelcomeEmail($email, $name);

        return [
            'success' => true,
            'user_id' => $userId,
            'message' => 'User registered successfully'
        ];
    }
}