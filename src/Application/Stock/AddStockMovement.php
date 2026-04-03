<?php

namespace App\Application\Stock;

use App\Domain\Repository\ProductRepositoryInterface;
use Psr\Log\LoggerInterface;

class AddStockMovement {
    private ProductRepositoryInterface $repository;
    private LoggerInterface $logger;

    public function __construct(ProductRepositoryInterface $repository, LoggerInterface $logger) {
        $this->repository = $repository;
        $this->logger = $logger;
    }

    public function execute(string $sku, int $quantity): void {
        $product = $this->repository->findBySku($sku);

        if (!$product) {
            $this->logger->error(404, ["Produit avec le SKU {$sku} introuvable"], ['sku' => $sku, 'quantite' => $quantity]);
            throw new \Exception("Produit avec le SKU {$sku} introuvable.");
        }

        // Si quantité positive -> Ajout, si négative -> Retrait
        if ($quantity > 0) {
            $product->addStock($quantity);
        } else {
            $product->removeStock(abs($quantity));
        }

        $this->repository->save($product);

        $this->logger->info("Mouvement de stock réussi", [
            'sku' => $sku,
            'modification' => $quantity,
            'nouveau_total' => $product->getQuantity()
        ]);
    }
}