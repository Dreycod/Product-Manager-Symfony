<?php

namespace App\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\EntityInterface;
use Psr\Log\LoggerInterface;

abstract class CRUDRepository extends ServiceEntityRepository
{
    protected LoggerInterface $logger;
    protected EntityManagerInterface $entityManager;

    public function __construct(ManagerRegistry $registry, string $entityClass, LoggerInterface $logger, EntityManagerInterface $entityManager)
    {
        parent::__construct($registry, $entityClass);
        $this->logger = $logger;
        $this->entityManager = $entityManager;
    }

    public function getAll(): array
    {
        $this->logger->info('Fetching all entities from the database');
        return $this->findAll();
    }

    public function save(EntityInterface $entity): void
    {
        $this->entityManager->persist($entity);
        $this->entityManager->flush();
        $this->logger->info('Entity saved to the database');
    }

    public function update(): void
    {
        $this->entityManager->flush();
        $this->logger->info('Entity updated in the database');
    }

    public function delete(EntityInterface $entity): void
    {
        $this->entityManager->remove($entity);
        $this->entityManager->flush();
        $this->logger->info('Entity deleted from the database');
    }

    public function findById(int $id): ?EntityInterface
    {
        $this->logger->info('Fetching entity by ID', ['id' => $id]);
        return $this->find($id);
    }
}
