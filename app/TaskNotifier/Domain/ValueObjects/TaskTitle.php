<?php

namespace App\TaskNotifier\Domain\ValueObjects;

use InvalidArgumentException;

class TaskTitle
{
    private string $value;

    public function __construct(string $value)
    {
        $cleanValue = trim($value);

        if(empty($cleanValue))
        {
            throw new InvalidArgumentException("El titulo no puede estar vacio");
        }

        if (strlen($cleanValue) > 200)
        {
            throw new InvalidArgumentException("El titulo es demasiado largo, usa la descripcion para eso");
        }

        $this->value=$cleanValue;
    }

    public function value(): string { return $this->value; }
}
