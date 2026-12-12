<?php

namespace App\Exceptions;

use Exception;

class AppException extends Exception
{
    private int $status;
    private mixed $detail = null;

    public function __construct($status, $detail = null)
    {
        parent::__construct(__("response.$status"), 0, null);
        $this->status = $status;
        $this->detail = $detail;
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function getJson(): mixed
    {
        return [
            'status' => $this->status,
            'message' => __("response.$this->status"),
            'detail' => $this->detail,
        ];
    }
}
