<?php

namespace App\Models\Exceptions;

use Exception;
use Throwable;

/**
* Thrown when there were problems during login
*/
class LoginException extends Exception {
    public function __construct(string $message = "", int $code = 0, ?Throwable $previous = null){
        parent::__construct($message, $code, $previous);
    }
}