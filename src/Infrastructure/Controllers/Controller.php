<?php
namespace App\Infrastructure\Controllers;

use Psr\Log\LoggerInterface;

abstract class Controller {
    protected LoggerInterface $logger;

    public function __construct(LoggerInterface $logger) {
        $this->logger = $logger;
    }

    protected function sendResponse(int $code, array $data): void {
        header('Content-Type: application/json');
        http_response_code($code);
        
        // On ajoute systématiquement le status pour le côté "Pro"
        $response = array_merge([
            'status' => ($code < 400) ? 'success' : 'error',
            'code'   => $code
        ], $data);

        echo json_encode($response);
        exit; // On arrête l'exécution après la réponse
    }
}
