<?php

namespace App\Repository;

use App\Entity\Task;
use Doctrine\ORM\EntityManagerInterface;

class MySqlTaskRepository implements TaskRepositoryInterface
{
    private EntityManagerInterface $entityManager;
    private \Doctrine\ORM\EntityRepository $repository;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
        $this->repository = $entityManager->getRepository(Task::class);
    }

    public function findAll(): array
    {
        return $this->repository->findBy([], ['id' => 'DESC']);
    }

    public function add(Task $task): void
    {
        $this->entityManager->persist($task);
        $this->entityManager->flush();
    }

    public function toggleComplete(int $id): void
    {
        $task = $this->repository->find($id);
        
        if (!$task) {
            throw new \Exception("Задача с ID {$id} не найдена");
        }
        
        $task->setCompleted(!$task->isCompleted());
        $this->entityManager->flush();
    }

    public function delete(int $id): void
    {
        $task = $this->repository->find($id);
        
        if (!$task) {
            throw new \Exception("Задача с ID {$id} не найдена");
        }
        
        $this->entityManager->remove($task);
        $this->entityManager->flush();
    }
}