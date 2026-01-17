<?php
namespace MyValuableVolatileMarketplace\Model;

class Comment {
    private int $id;
    private string $text;
    private string $author;

    public function __construct(int $id, string $text, string $author) {
        $this->id = $id;
        $this->text = $text;
        $this->author = $author;
    }

    public function getId(): int { 
        return $this->id; 
    }
    
    public function getText(): string { 
        return $this->text; 
    }
    
    public function getAuthor(): string { 
        return $this->author; 
    }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'text' => $this->text,
            'author' => $this->author
        ];
    }
}