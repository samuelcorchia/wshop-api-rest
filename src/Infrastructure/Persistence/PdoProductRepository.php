<?php
namespace App\Infrastructure\Persistence;

use App\Domain\Models\Product;
use App\Domain\Repository\ProductRepositoryInterface;
use PDO;

class PdoProductRepository implements ProductRepositoryInterface {
    private PDO $connection;

    public function __construct(PDO $connection) {
        $this->connection = $connection;
    }

    /**
     * Récupère tous les produits en BDD
     * @return Product[]
     */
    public function findAll(): array {
        $stmt = $this->connection->query("SELECT * FROM products");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $products = [];
        foreach ($rows as $row) {
            $products[] = new Product(
                (int)$row['id'], 
                $row['sku'], 
                $row['name'],
                (int)$row['stock_quantity']
            );
        }

        return $products;
    }

    /**
     * Récupère un produit de la base de données par son identifiant en BDD
     * @return Product[]
     */
    public function findById(int $id): ?Product {
        $stmt = $this->connection->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        if (!$row) return null;

        return new Product(
            (int)$row['id'], 
            $row['sku'], 
            $row['name'],
            (int)$row['stock_quantity']
        );
    }

    /**
     * Récupère un produit de la base de données par son sku en BDD
     * @return Product[]
     */
    public function findBySku(string $sku): ?Product {
        $stmt = $this->connection->prepare("SELECT * FROM products WHERE sku = :sku");
        $stmt->execute(['sku' => $sku]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) return null;

        // On transforme la ligne SQL en Objet du Domaine
        return new Product(
            (int)$row['id'], 
            $row['sku'], 
            $row['name'],
            (int)$row['stock_quantity']
        );
    }

    /**
     * Enregistre le stock d'un produit en BDD
     */
    public function save(Product $product): void {
        $stmt = $this->connection->prepare("
            UPDATE products 
            SET stock_quantity = :qty 
            WHERE id = :id
        ");
        
        $stmt->execute([
            'qty' => $product->getQuantity(),
            'id'  => $product->getId()
        ]);
    }

    /**
     * Crée un produit en BDD
     */
    public function create(Product $product): void {
        $stmt = $this->connection->prepare("
            INSERT INTO products (sku, name, stock_quantity) 
            VALUES (:sku, :name, :quantity)
        ");
        $stmt->execute([
            'sku'      => $product->getSku(),
            'name'     => $product->getName(),
            'quantity' => $product->getQuantity()
        ]);
        // Optionnel : on pourrait récupérer l'ID généré pour mettre à jour l'objet
    }

    /**
     * Modifie un produit en BDD
     */
    public function update(Product $product): void {
        $stmt = $this->connection->prepare("
            UPDATE products 
            SET sku = :sku, name = :name, stock_quantity = :quantity 
            WHERE id = :id
        ");
        $stmt->execute([
            'sku'      => $product->getSku(),
            'name'     => $product->getName(),
            'quantity' => $product->getQuantity(),
            'id'       => $product->getId()
        ]);
    }

    /**
     * Supprime un produit en BDD
     */
    public function delete(Product $product): void {
        $stmt = $this->connection->prepare("
            DELETE FROM products 
            WHERE id = :id
        ");
        
        $stmt->execute([
            'id'  => $product->getId()
        ]);
    }
}