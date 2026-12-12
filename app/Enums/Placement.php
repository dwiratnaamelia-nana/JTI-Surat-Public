<?php

namespace App\Enums;

enum Placement: string
{
    case External = 'external'; // Kebutuhan eksternal
    case Internal = 'internal'; // Kebutuhan internal

    public function getLabel(): string
    {
        return match ($this) {
            self::External => __('submissions.placement.' . $this->value),
            self::Internal => __('submissions.placement.' . $this->value),
        };
    }
}
