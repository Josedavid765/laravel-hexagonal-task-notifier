<?php

namespace App\TaskNotifier\UI\Controllers;

use App\TaskNotifier\Application\UseCases\GetAllTasksUseCase;
use Illuminate\Http\JsonResponse;

class GetAllTasksController
{
    private GetAllTasksUseCase $useCase;

    public function __construct(GetAllTasksUseCase $useCase)
    {
        $this->useCase = $useCase;
    }

    public function __invoke(): JsonResponse
    {
        $tasks = $this->useCase->execute();

        $responseData = array_map(function ($task){
            return [
                'id'          => $task->getId()->value(),
                'title'       => $task->getTitle()->value(),
                'description' => $task->getDescription()->value(),
                'status'      => $task->getStatus()->value(),
            ];
        }, $tasks);

        return response()->json($responseData);
    }
}
