<?php

namespace App\Repository;

use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Psr\Log\LoggerInterface;

/**
 * @extends CRUDRepository<Product>
 */
class ProductRepository extends CRUDRepository
{
    public function __construct(ManagerRegistry $registry, LoggerInterface $logger, EntityManagerInterface $entityManager)
    {
        parent::__construct($registry, Product::class, $logger, $entityManager);
    }

    public function findByName(string $name): array
    {
        $this->logger->info('Fetching products by name', ['name' => $name]);
        return $this->findBy(['Name' => $name]);
    }
}
