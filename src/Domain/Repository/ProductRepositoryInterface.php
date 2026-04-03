<?php

namespace App\Domain\Repository;

use App\Domain\Models\Product;

interface ProductRepositoryInterface {
    public function findAll(): array;
    public function findById(int $id): ?Product;
    public function findBySku(string $sku): ?Product;
    public function save(Product $product): void; // Souvent utilisé pour l'update simple
    public function create(Product $product): void;
    public function update(Product $product): void;
    public function delete(Product $product): void;
}