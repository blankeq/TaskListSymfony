<?php

namespace App\Controller;

use App\Entity\Task;
use App\Repository\TaskRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TaskController extends AbstractController
{
    private TaskRepositoryInterface $repository;

    public function __construct(TaskRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    #[Route('/', name: 'task_list')]
    public function list(): Response
    {
        $tasks = $this->repository->findAll();

        return $this->render('task/list.html.twig', [
            'tasks' => $tasks,
        ]);
    }

    #[Route('/task/add', name: 'task_add')]
    public function add(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            $title = trim($request->request->get('title', ''));
            
            if (empty($title)) {
                return $this->render('task/add.html.twig', [
                    'error' => 'Название задачи обязательно',
                ]);
            }
            
            $task = new Task();
            $task->setTitle($title);
            
            $this->repository->add($task);
            
            return $this->redirectToRoute('task_list');
        }
        
        return $this->render('task/add.html.twig');
    }

    #[Route('/task/toggle/{id}', name: 'task_toggle', methods: ['POST'])]
    public function toggleComplete(int $id): Response
    {
        try {
            $this->repository->toggleComplete($id);
        } catch (\Exception $e) {
            $this->addFlash('error', $e->getMessage());
        }
        
        return $this->redirectToRoute('task_list');
    }

    #[Route('/task/delete/{id}', name: 'task_delete', methods: ['POST'])]
    public function delete(int $id): Response
    {
        try {
            $this->repository->delete($id);
            $this->addFlash('success', 'Задача удалена');
        } catch (\Exception $e) {
            $this->addFlash('error', $e->getMessage());
        }
        
        return $this->redirectToRoute('task_list');
    }
}