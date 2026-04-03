<?php
use PHPUnit\Framework\TestCase;
use App\Domain\Models\Product;

class ProductTest extends TestCase {
    public function testStockAddOK() {
        $product = new Product(1, "TEST-SKU", "TEST-NAME", 10);
        $product->addStock(5);
        $this->assertEquals(15, $product->getQuantity());
    }

    public function testStockRemoveOK() {
        $product = new Product(1, "TEST-SKU", "TEST-NAME", 10);
        $product->removeStock(3);
        $this->assertEquals(7, $product->getQuantity());
    }

    public function testStockAddKO(): void {
        $product = new Product(1, "IPHONE-15", "IPHONE-15", 10);

        // 1. On annonce ce qu'on attend comme erreur
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("La quantité doit être positive");

        // 2. On déclenche l'action qui doit échouer
        $product->addStock(-100); 
    }

    public function testRemoveKO(): void {
        $product = new Product(1, "IPHONE-15", "IPHONE-15", 10);

        // 1. On annonce ce qu'on attend comme erreur
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("La quantité doit être positive");

        // 2. On déclenche l'action qui doit échouer
        $product->removeStock(-100); 
    }

    public function testNoStockKO(): void {
        $product = new Product(1, "IPHONE-15", "IPHONE-15", 10);

        // 1. On annonce ce qu'on attend comme erreur
        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage("Stock insuffisant");

        // 2. On déclenche l'action qui doit échouer
        $product->removeStock(100); 
    }
}