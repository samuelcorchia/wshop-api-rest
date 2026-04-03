<?php
namespace App\Infrastructure\Security;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthService {
    private string $key;
    private string $algo = 'HS256';

    public function __construct() {
        // On récupère la clé depuis l'environnement, 
        // avec une valeur par défaut ou une exception si vide
        $this->key = getenv('JWT_SECRET') ?: 'default_fallback_key_not_for_prod';
    }

    public function generateToken(int $userId): string {
        $payload = [
            'iss' => 'unify-inventory',
            'iat' => time(),
            'exp' => time() + 3600, // Valide 1 heure
            'sub' => $userId
        ];
        return JWT::encode($payload, $this->key, $this->algo);
    }

    public function validateToken(?string $token): ?int {
        if (!$token) return null;
        try {
            $decoded = JWT::decode($token, new Key($this->key, $this->algo));
            return (int) $decoded->sub;
        } catch (\Exception $e) {
            return null;
        }
    }
}