<?php
namespace MyValuableVolatileMarketplace\Model;

class Repository {
    private array $products;

    public function __construct() {
        $this->products = [];
        $this->initializeSampleData();
    }

    private function initializeSampleData(): void {
        $singletonMug = new Product(
            1, 
            "Singleton Mug", 
            "A mug that ensures you never have more than one sip at a time.", 
            15.99,
            [
                new Comment(1, "Keeps my coffee consumption under control!", "JavaJuggler"),
                new Comment(2, "I tried to pour more coffee, but it refused!", "CodeCaffeinator")
            ]
        );

        $factoryTea = new Product(
            2, 
            "Factory Method Tea", 
            "Tea bags that instantiate different flavors randomly.", 
            9.99,
            [
                new Comment(3, "Every cup is a surprise!", "TeaFactoryMaster"),
                new Comment(4, "Got peppermint when I wanted chamomile... interesting concept!", "FlavorFluctuator")
            ]
        );

        $observerNotebook = new Product(
            3, 
            "Observer Notebook", 
            "Updates itself whenever you write in another notebook.", 
            25.49,
            [
                new Comment(5, "Now my notes sync without Wi-Fi!", "SyncScribe"),
                new Comment(6, "Unfortunately, it also copies my mistakes.", "BugCatcher")
            ]
        );

        $decoratorShoes = new Product(
            4, 
            "Decorator Shoes", 
            "Shoes that dynamically attach accessories for different occasions.", 
            79.99,
            [
                new Comment(7, "Went from sneakers to formal shoes in seconds!", "AccessoRiser"),
                new Comment(8, "I added too many accessories, now they look ridiculous.", "FashionOverload")
            ]
        );

        $proxyMirror = new Product(
            5, 
            "Proxy Mirror", 
            "Only shows your reflection when authorized.", 
            49.99,
            [
                new Comment(9, "Finally, a mirror that respects my privacy!", "ReflectionRebel"),
                new Comment(10, "It locked me out of my own reflection...", "PrivacyPunisher")
            ]
        );

        $this->products[] = $singletonMug;
        $this->products[] = $factoryTea;
        $this->products[] = $observerNotebook;
        $this->products[] = $decoratorShoes;
        $this->products[] = $proxyMirror;
    }

    public function getProducts(): array {
        return $this->products;
    }

    public function addProduct(Product $product): void {
        $product->setId($this->getNextId());
        $this->products[] = $product;
    }

    private function getNextId(): int {
        if (empty($this->products)) {
            return 1;
        }
        $lastProduct = end($this->products);
        return $lastProduct->getId() + 1;
    }
}