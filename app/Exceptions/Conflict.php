<?php

namespace App\Exceptions;

class Conflict extends AppException
{
    public function __construct(mixed $detail = null)
    {
        parent::__construct(409, $detail);
    }
}
