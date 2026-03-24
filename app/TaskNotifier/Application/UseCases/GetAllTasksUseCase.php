<?php

namespace App\TaskNotifier\Application\UseCases;

use App\TaskNotifier\Application\Ports\TaskRepositoryPort;

class GetAllTasksUseCase
{
    public function __construct(private TaskRepositoryPort $repository) {}

    public function execute(): array { return $this->repository->findAll(); }
}
