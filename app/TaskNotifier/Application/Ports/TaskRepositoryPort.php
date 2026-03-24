<?php

namespace App\TaskNotifier\Application\Ports;

use App\TaskNotifier\Domain\Entities\Task;
use App\TaskNotifier\Domain\ValueObjects\TaskId;

interface TaskRepositoryPort
{
    Public function save(Task $task): void;
    Public function findAll(): array;
    Public function findById(TaskId $taskId): ?Task;
    public function delete(TaskId $taskId): void;
}
