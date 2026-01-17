<?php
namespace MyValuableVolatileMarketplace\Model;

class Product {
    private int $id;
    private string $name;
    private string $description;
    private float $price;
    private array $comments;

    public function __construct(int $id, string $name, string $description, float $price, array $comments = []) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->price = $price;
        $this->comments = $comments;
    }

    public function setId(int $id): void { 
        $this->id = $id; 
    }
    
    public function getId(): int { 
        return $this->id; 
    }
    
    public function getName(): string { 
        return $this->name; 
    }
    
    public function getDescription(): string { 
        return $this->description; 
    }
    
    public function getPrice(): float { 
        return $this->price; 
    }
    
    public function getComments(): array { 
        return $this->comments; 
    }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'comments' => array_map(fn($c) => $c->toArray(), $this->comments)
        ];
    }
}