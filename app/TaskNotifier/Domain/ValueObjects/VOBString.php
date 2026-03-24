<?php

namespace App\TaskNotifier\Domain\ValueObjects;

abstract class VOBString
{
    protected string $value;

    public function __construct(string $value)
    {
        $this->value = trim($value);
    }

    public function value(): string { return $this->value; }
}
