<?php

namespace App\TaskNotifier\Application\Ports;

use App\TaskNotifier\Domain\Entities\Task;

interface TaskNotifierPort
{
    public function notifierTaskCreated(Task $task): void;
}
