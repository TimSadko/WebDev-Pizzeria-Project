<?php

namespace App\Exception;

use Exception;
use Throwable;

/**
* Thrown when there were problems during login
*/
class LoginException extends Exception {
    private ?array $data;

    public function __construct(string $message = "", ?array $data = null, int $code = 0, ?Throwable $previous = null){
        parent::__construct($message, $code, $previous);

        $this->data = $data;
    }

    public function getData() : ?array {
        return $this->data;
    }
}