<?php

namespace App\TaskNotifier\Domain\Entities;

use App\TaskNotifier\Domain\ValueObjects\TaskId;
use App\TaskNotifier\Domain\ValueObjects\TaskStatus;
use App\TaskNotifier\Domain\ValueObjects\TaskTitle;
use App\TaskNotifier\Domain\ValueObjects\VOBString;

class Task
{
    private TaskId $id;
    private TaskTitle $title;
    private VOBString $description;
    private TaskStatus $status;

    public function __construct(TaskId $id, TaskTitle $title, VOBString $description, ?TaskStatus $status=null)
    {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->status = $status ?? new TaskStatus('pending');
    }

    public function getId(): TaskId { return $this->id; }
    public function getTitle(): TaskTitle { return $this->title; }
    public function getDescription(): VOBString { return $this->description; }
    public function getStatus(): VOBString { return $this->status; }

    public function markAsDone(): void
    {
        $this->status = new TaskStatus('done');
    }
}
