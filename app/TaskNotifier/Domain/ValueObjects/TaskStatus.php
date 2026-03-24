<?php

namespace App\TaskNotifier\Domain\ValueObjects;

use InvalidArgumentException;

class TaskStatus extends VOBString
{
    public function __construct(string $value)
    {
        if(!in_array($value, ['pending', 'done'])){
            throw new InvalidArgumentException("Estado no valido. Solo se puede ser 'pending' o 'done'");
        }

        parent::__construct($value);
    }
}
