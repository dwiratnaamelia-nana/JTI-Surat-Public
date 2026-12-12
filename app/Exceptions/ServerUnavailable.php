<?php

namespace App\Exceptions;

class ServerUnavailable extends AppException
{
    public function __construct(mixed $detail = null)
    {
        parent::__construct(503, $detail);
    }
}
