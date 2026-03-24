<?php

namespace App\TaskNotifier\Infrastructure\Notifiers;

use App\TaskNotifier\Application\Ports\TaskNotifierPort;
use App\TaskNotifier\Domain\Entities\Task;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class N8nTaskNotifier implements TaskNotifierPort
{
    public function notifierTaskCreated(Task $task): void
    {
        $webHookUrl = 'https://practicas.enikma.axarnet.dev/webhook/crear-tarea';

        if(empty($webHookUrl)) { return; }

        Http::post($webHookUrl, [
            'event' => 'task.created',
            'task_id' => $task->getId()->value(),
            'title' => $task->getTitle()->value(),
            'description' => $task->getDescription()->value(),
            'status' => $task->getStatus()->value(),
            'occurred_at' => Carbon::now()->toDateTimeString(),
            'message' => "🚀 Nueva tarea creada: " . $task->getTitle()->value()
        ]);
    }
}
