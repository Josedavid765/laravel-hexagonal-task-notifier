<?php

namespace App\TaskNotifier\Application\DTOs;

readonly class CreateTaskDTOs
{
    public function __construct(
        public string $title,
        public string $description=''
        ){
        }

    public function getTitle(): string { return $this->title; }
    public function getDescription(): string { return $this->description; }
}
