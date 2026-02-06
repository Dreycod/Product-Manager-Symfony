<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product implements EntityInterface, \JsonSerializable
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $Price = null;
    #[ORM\Column(length: 255)]
    private ?string $Name = null;
    #[ORM\Column]
    private ?int $Stock = null;

    public function __construct(?int $id = null, ?string $Name = null, ?int $Price = null, ?int $Stock = null)
    {
        $this->id = $id;
        $this->Name = $Name;
        $this->Price = $Price;
        $this->Stock = $Stock;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->Name;
    }   

    public function setName(string $Name): static
    {
        $this->Name = $Name;

        return $this;
    }

    public function getStock(): ?int
    {
        return $this->Stock;
    }

    public function setStock(int $Stock): static 
    {
        $this->Stock = $Stock;
        return $this;
    }
    
    public function getPrice(): ?int
    {
        return $this->Price;
    }

    public function setPrice(int $Price): static
    {
        $this->Price = $Price;

        return $this;
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->Name,
            'price' => $this->Price,
            'stock' => $this->Stock,
        ];
    }
}
