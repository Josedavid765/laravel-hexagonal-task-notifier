<?php

namespace App\TaskNotifier\Infrastructure\Repositories;

use App\TaskNotifier\Application\Ports\TaskRepositoryPort;
use App\TaskNotifier\Domain\Entities\Task;
use App\TaskNotifier\Domain\ValueObjects\TaskId;
use App\TaskNotifier\Domain\ValueObjects\TaskTitle;
use App\TaskNotifier\Domain\ValueObjects\TaskDescription;
use App\TaskNotifier\Domain\ValueObjects\TaskStatus;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TaskPostgresRepository implements TaskRepositoryPort
{
    public function save(Task $task): void
    {
        $now = Carbon::now();

        DB::table('tasks')->updateOrInsert(
            ['id' => $task->getId()->value()],
            [
                'title'         => $task->getTitle()->value(),
                'description'   => $task->getDescription()->value(),
                'status'        => $task->getStatus()->value(),
                'updated_at'     => $now,
            ]
        );
    }

    public function findAll(): array
    {
        $rows = DB::table('tasks')->get();

        return $rows->map(fn($row) => $this->mapToEntity($row))->toArray();
    }

    public function findById(TaskId $taskId): ?Task
    {
        $row = DB::table('tasks')->where('id', $taskId->value())->first();

        return $row ? $this->mapToEntity($row) : null;
    }

    public function delete(TaskId $taskId): void
    {
        $row = DB::table('tasks')->where('id', $taskId->value())->delete();
    }

    private function mapToEntity($row): Task
    {
        return new Task(
            new TaskId($row->id),
            new TaskTitle($row->title),
            new TaskDescription($row->description ?? ''),
            new TaskStatus($row->status)
        );
    }
}
