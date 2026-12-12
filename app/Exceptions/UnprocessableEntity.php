<?php

namespace App\Exceptions;

class UnprocessableEntity extends AppException
{
    public function __construct(mixed $detail = null)
    {
        parent::__construct(422, $detail);
    }
}
