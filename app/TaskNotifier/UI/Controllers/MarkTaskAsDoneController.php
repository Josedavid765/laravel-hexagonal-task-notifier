<?php

namespace App\TaskNotifier\UI\Controllers;

use App\TaskNotifier\Application\UseCases\MarkTaskAsDoneUseCase;
use Exception;
use Illuminate\Http\JsonResponse;

class MarkTaskAsDoneController
{
    private MarkTaskAsDoneUseCase $useCase;

    public function __construct(MarkTaskAsDoneUseCase $useCase)
    {
        $this->useCase = $useCase;
    }

    public function __invoke(string $id): JsonResponse
    {
        try{
            $this->useCase->execute($id);

            return response()->json([
                'message' => '¡Tarea completada con exito! Al fin haces algo vago de mierda XD'
            ]);
        }catch(Exception $e){
            return response()->json([
                'error' => $e->getMessage()
            ],400);
        }
    }
}
