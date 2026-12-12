<?php

namespace App\Exceptions;

class Forbidden extends AppException
{
    public function __construct(mixed $detail = null)
    {
        parent::__construct(403, $detail);
    }
}
