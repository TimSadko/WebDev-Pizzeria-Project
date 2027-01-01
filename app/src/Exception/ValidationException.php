<?php

namespace App\Exception;

use Exception;
use Throwable;

/**
* Thrown when there were problems with validation
*/
class ValidationException extends Exception {
    private array $errors;

    public function __construct(array $errors, int $code = 0, ?Throwable $previous = null){
        parent::__construct("", $code, $previous);

        $this->errors = $errors;
    }

    public function getErrors() : array {
        return $this->errors;
    }
}