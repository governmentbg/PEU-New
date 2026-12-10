<?php

declare(strict_types=1);

namespace site\exceptions;

use Exception;

class ValidationException extends Exception
{
    protected array $errors = [];

    public function setErrors(array $errors): static
    {
        $this->errors = $errors;

        return $this;
    }
    public function getErrors(): array
    {
        return $this->errors;
    }
}
