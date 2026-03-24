<?php

namespace App\TaskNotifier\UI\Controllers;

use App\TaskNotifier\Application\UseCases\DeleteTaskUseCase;
use Illuminate\Http\JsonResponse;

class DeleteTaskController
{
    private DeleteTaskUseCase $useCase;

    public function __construct(DeleteTaskUseCase $useCase)
    {
        $this->useCase = $useCase;
    }

    public function __invoke(string $id): JsonResponse
    {
        $this->useCase->execute($id);

        return response()->json([
            'message' => 'tarea eliminada con exito'
        ]);
    }
}
