<?php

namespace App\Exceptions;

class NotFound extends AppException
{
    public function __construct(mixed $detail = null)
    {
        parent::__construct(404, $detail);
    }
}
