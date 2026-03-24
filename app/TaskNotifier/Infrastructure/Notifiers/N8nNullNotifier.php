<?php

namespace App\TaskNotifier\Infrastructure\Notifiers;

use App\TaskNotifier\Application\Ports\TaskNotifierPort;
use App\TaskNotifier\Domain\Entities\Task;

class N8nNullNotifier implements TaskNotifierPort
{
    /**
     * El nombre del método DEBE coincidir con la interfaz: notifierTaskCreated
     */
    public function notifierTaskCreated(Task $task): void
    {
        // Lo dejamos vacío a propósito. 
        // Es un "Null Object" para que el sistema no intente conectar con n8n.
    }
}