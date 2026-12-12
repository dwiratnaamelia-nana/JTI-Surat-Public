<?php

namespace App\Exceptions;

class InternalServerError extends AppException
{
    public function __construct(mixed $detail = null)
    {
        parent::__construct(500, $detail);
    }
}
