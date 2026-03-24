<?php

namespace App\TaskNotifier\UI\Controllers;

use App\TaskNotifier\Application\UseCases\CreateTaskUseCase;
use App\TaskNotifier\Application\DTOs\CreateTaskDTOs;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;
use Exception;

class CreateTaskController
{
    private CreateTaskUseCase $useCase;

    public function __construct(CreateTaskUseCase $useCase)
    {
        $this->useCase = $useCase;
    }

    public function __invoke(Request $request):JsonResponse
    {
        try{
            $dto = new CreateTaskDTOs(
                $request->input('title', ''),
                $request->input('description', '')
            );

            $task = $this->useCase->execute($dto);

            return response()->json([
                'message' => '¡Compañero, mira mi UI Hexagonal!',
                'task_id' => $task->getId()->value()   
            ], 201);
        }catch(InvalidArgumentException $e){
            return response()->json(['error' => $e->getMessage()], 400);
        }catch(Exception $e){
            return response()->json(['error' => 'Error de servidor: ' . $e->getMessage()], 500);
        }
    }
}
