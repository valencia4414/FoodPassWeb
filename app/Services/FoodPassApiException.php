<?php

namespace App\Services;

use RuntimeException;
use Throwable;

class FoodPassApiException extends RuntimeException
{
    public function __construct(string $message, int $status = 500, ?Throwable $previous = null)
    {
        parent::__construct($message, $status, $previous);
    }
}
