<?php

namespace App\TaskNotifier\Application\UseCases;

use App\TaskNotifier\Application\Ports\TaskRepositoryPort;
use App\TaskNotifier\Domain\ValueObjects\TaskId;

class DeleteTaskUseCase
{
    public function __construct(private TaskRepositoryPort $repository) {}

    public function execute(string $id): void
    {
        $this->repository->delete(new TaskId($id));
    }
}
