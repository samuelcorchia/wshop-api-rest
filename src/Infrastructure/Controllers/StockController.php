<?php

namespace App\Infrastructure\Controllers;

use App\Application\Stock\AddStockMovement;
use Psr\Log\LoggerInterface;

class StockController extends Controller {
    private AddStockMovement $addStockMovement;
    
    public function __construct(AddStockMovement $addStockMovement, LoggerInterface $logger) {
        parent::__construct($logger);
        $this->addStockMovement = $addStockMovement;
    }

    public function handleRequest(): void {
        try {
            // 1. Lecture du corps de la requête
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);

            // 2. Validation basique
            if (!isset($data['sku']) || !isset($data['quantity'])) {
                // CORRECTION : Message d'abord, puis tableau de contexte
                $this->logger->warning("Validation échouée : SKU ou Quantity manquant");
                $this->sendResponse(400, ['message' => 'SKU et Quantity sont requis.']);
                return;
            }

            // 3. Appel du Use Case
            $this->addStockMovement->execute(
                $data['sku'], 
                (int)$data['quantity']
            );

            $this->logger->info("Stock mis à jour pour le SKU: " . $data['sku']);
            $this->sendResponse(200, ['message' => 'Stock mis à jour avec succès']);

        } catch (\DomainException $e) {
            // Erreur métier (ex: stock insuffisant) - Code 422 Unprocessable Entity
            $this->logger->error("Erreur métier stock : " . $e->getMessage());
            $this->sendResponse(422, ['message' => $e->getMessage()]);
        } catch (\Exception $e) {
            // Erreur technique ou ressource non trouvée
            $this->logger->error("Erreur technique stock : " . $e->getMessage());
            $this->sendResponse(404, ['message' => $e->getMessage()]);
        }
    }
}