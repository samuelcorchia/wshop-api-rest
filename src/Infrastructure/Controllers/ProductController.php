<?php
namespace App\Infrastructure\Controllers;

use App\Infrastructure\Persistence\PdoProductRepository;
use App\Domain\Models\Product;
use Psr\Log\LoggerInterface;

class ProductController extends Controller {
    private PdoProductRepository $repository;

    public function __construct(PdoProductRepository $repository, LoggerInterface $logger) {
        parent::__construct($logger);
        $this->repository = $repository;
    }

    /**
     * GET /api/products
     */
    public function list(): void 
    {
        try {
            $id = $_GET['id'] ?? null;
            if ($id !== null) {
                $product = $this->repository->findById((int)$id);
                if (!$product) {
                    $this->sendResponse(404, ['message' => "Produit avec l'ID $id non trouvé."]);
                    return;
                }
                $this->sendResponse(200, ['data' => $product]);
            } else {
                $products = $this->repository->findAll();
                $this->sendResponse(200, [
                    'count' => count($products),
                    'data'  => $products
                ]);
            }
        } catch (\Throwable $e) {
            $this->logger->error("Erreur list produits : " . $e->getMessage());
            $this->sendResponse(500, ['message' => "Erreur interne"]);
        }
    }

    /**
     * POST /api/products
     * Body: {"sku": "IPHONE-15", name: "toto", "quantity": 10}
     */
    public function create(): void {
        try {
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);
            $product = new Product(0, $data['sku'], $data['name'], (int)$data['quantity']);           
            $this->repository->create($product);
            $this->logger->info("Produit crée", ['sku' => $data['sku']]);
            $this->sendResponse(201, ['message' => 'Produit créé']);
        } catch (\Throwable $e) {
            $this->logger->error("Erreur create produit : " . $e->getMessage());
            $this->sendResponse(500, ['message' => "Erreur lors de la creation"]);
        }
    }

    /**
     * PUT /api/products
     * Body: {"id": 5, "sku": "IP-1001", name: "IPHONE-1001", "quantity": 1}
     */
    public function update(): void {
        try {
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);
            $id = isset($data['id']) ? (int)$data['id'] : null;
            if (!$id) {
                $this->sendResponse(400, ['message' => "ID manquant pour la mise à jour"]);
                return;
            }
            $product = $this->repository->findById($id);
            if (!$product) {
                $this->sendResponse(404, ['message' => "Produit non trouvé"]);
                return;
            }
            $updatedProduct = new Product(
                $id, 
                $data['sku'] ?? $product->getSku(), 
                $data['name'] ?? $product->getName(), 
                (int)($data['quantity'] ?? $product->getQuantity())
            );
            $this->repository->update($updatedProduct);
            $this->logger->info("Produit mis à jour", ['id' => $id, 'sku' => $updatedProduct->getSku()]);
            $this->sendResponse(200, ['message' => 'Produit mis à jour avec succès']);
        } catch (\Throwable $e) {
            $this->logger->error("Erreur update produit : " . $e->getMessage());
            $this->sendResponse(500, ['message' => "Erreur lors de la mise à jour"]);
        }
    }

    /**
     * DELETE /api/products
     * Body: {"id": 1}
     */
    public function delete(): void {
        try {
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);
            $id = isset($data['id']) ? (int)$data['id'] : null;
            if (!$id) {
                $this->sendResponse(400, ['message' => "ID manquant pour la suppression"]);
                return;
            }
            $product = $this->repository->findById($id);
            if (!$product) {
                $this->sendResponse(404, ['message' => "Produit non trouvé"]);
                return;
            }
            $this->repository->delete($product);
            $this->logger->info("Produit supprimé", ['id' => $id]);
            $this->sendResponse(200, ['message' => 'Produit supprimé avec succès']);
        } catch (\Throwable $e) {
            $this->logger->error("Erreur delete produit : " . $e->getMessage());
            $this->sendResponse(500, ['message' => "Erreur lors de la suppression"]);
        }
    }
}