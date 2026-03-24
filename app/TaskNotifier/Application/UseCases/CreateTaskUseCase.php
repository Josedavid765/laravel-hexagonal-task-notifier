<?php

namespace App\TaskNotifier\Application\UseCases;

use App\TaskNotifier\Application\DTOs\CreateTaskDTOs;
use App\TaskNotifier\Application\Ports\TaskNotifierPort;
use App\TaskNotifier\Application\Ports\TaskRepositoryPort;
use App\TaskNotifier\Domain\Entities\Task;
use App\TaskNotifier\Domain\ValueObjects\TaskDescription;
use App\TaskNotifier\Domain\ValueObjects\TaskId;
use App\TaskNotifier\Domain\ValueObjects\TaskTitle;
use App\TaskNotifier\Domain\ValueObjects\TaskStatus;

class CreateTaskUseCase
{
    private TaskRepositoryPort $repository;
    private TaskNotifierPort $notifier;

    public function __construct(TaskRepositoryPort $repository, TaskNotifierPort $notifier)
    {
        $this->repository = $repository;
        $this->notifier = $notifier;
    }

    public function execute(CreateTaskDTOs $dto): Task
    {
        $id = new TaskId();
        $taskTitle = new TaskTitle($dto->getTitle());
        $taskDesc = new TaskDescription($dto->getDescription());


        $newTask = new Task($id, $taskTitle, $taskDesc, new TaskStatus('pending'));

        $this->repository->save($newTask);
        $this->notifier->notifierTaskCreated($newTask);

        return $newTask;
    }
}
