<?php

namespace App\Domain\Models;

class Product {
    public int $id;
    public string $sku;
    public string $name;
    public int $quantity;

    public function __construct(int $id, string $sku, string $name, int $quantity) {
        $this->id = $id;
        $this->sku = $sku;
        $this->name = $name;
        $this->quantity = $quantity;
    }

    public function addStock(int $amount): void {
        if ($amount <= 0) 
            throw new \InvalidArgumentException("La quantité doit être positive");
        $this->quantity += $amount;
    }

    public function removeStock(int $amount): void {
        if ($amount <= 0) 
            throw new \InvalidArgumentException("La quantité doit être positive");
        
        if ($this->quantity < $amount)
            throw new \DomainException("Stock insuffisant pour le produit {$this->sku}");
        
        $this->quantity -= $amount;
    }

    // Getters pour l'Infrastructure
    public function getId(): int { 
        return $this->id; 
    }

    public function getQuantity(): int { 
        return $this->quantity; 
    }
    
    public function getSku(): string { 
        return $this->sku; 
    }

    public function getName(): string { 
        return $this->name; 
    }
}