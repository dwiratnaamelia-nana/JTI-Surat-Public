<?php

namespace App\Exceptions;

class BadRequest extends AppException
{
    public function __construct(mixed $detail = null)
    {
        parent::__construct(400, $detail);
    }
}
