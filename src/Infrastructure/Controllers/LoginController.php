<?php

namespace App\Infrastructure\Controllers;

use App\Infrastructure\Security\AuthService;
use Psr\Log\LoggerInterface;

class LoginController extends Controller {
    private AuthService $authService;

    public function __construct(AuthService $authService, LoggerInterface $logger) {
        parent::__construct($logger); 
        $this->authService = $authService;
    }

    public function handleRequest(): void {
        $input    = json_decode(file_get_contents('php://input'), true);
        $email    = $input['email'] ?? '';
        $password = $input['password'] ?? '';

        // Récupération du mock (indexé par email)
        $users = require __DIR__ . '/../../../config/users.php';

        if (isset($users[$email]) && password_verify($password, $users[$email]['password'])) {
            $user  = $users[$email];
            $token = $this->authService->generateToken($user['id']);
            $this->logger->info("Token créé pour l'utilisateur", [
                "id"    => $user['id'], 
                "email" => $email, 
                "role"  => $user["role"]
            ]);

            $this->sendResponse(200, [
                'token' => $token,
                'user'  => [
                    'id'    => $user['id'],
                    'email' => $email,
                    'role'  => $user['role']
                ]
            ]);
        } else {
            $this->logger->warning("Identifiants incorrects", ["email" => $email]);           
            $this->sendResponse(401, ['message' => 'Identifiants incorrects']);       
        }
    }
}