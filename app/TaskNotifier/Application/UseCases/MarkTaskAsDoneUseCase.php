<?php

namespace App\TaskNotifier\Application\UseCases;

use App\TaskNotifier\Application\Ports\TaskRepositoryPort;
use App\TaskNotifier\Domain\ValueObjects\TaskId;
use Exception;

class MarkTaskAsDoneUseCase
{
    public function __construct(private TaskRepositoryPort $repository) {}

    public function execute(string $id): void
    {
        $taskId = new TaskId($id);
        $task = $this->repository->findById($taskId);

        if(!$task) { throw new Exception("Tarea no encontrada"); }

        $task->markAsDone();

        $this->repository->save($task);
    }
}
