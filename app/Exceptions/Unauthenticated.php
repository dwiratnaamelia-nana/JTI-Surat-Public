<?php

namespace App\Exceptions;

class Unauthenticated extends AppException
{
    public function __construct(mixed $detail = null)
    {
        parent::__construct(401, $detail);
    }
}
