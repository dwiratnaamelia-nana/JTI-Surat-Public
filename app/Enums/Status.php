<?php

namespace App\Enums;

enum Status: string
{
    // Approval & Process statuses
    case WaitingForProcess = 'waiting_for_process'; // student submit pengajuan
    case PartiallyProcessed = 'partially_processed'; // admin memproses pengajuan
    case FullyProcessed = 'fully_processed'; // admin cetak surat; student bisa ambil
    case Processed = 'processed'; // surat sudah diambil student; pengajuan selesai
    case Rejected = 'rejected'; // pengajuan ditolak

    public function getLabel(): string
    {
        return match ($this) {
            self::WaitingForProcess => __('statuses.' . $this->value . '.label'),
            self::PartiallyProcessed => __('statuses.' . $this->value . '.label'),
            self::FullyProcessed => __('statuses.' . $this->value . '.label'),
            self::Processed => __('statuses.' . $this->value . '.label'),
            self::Rejected => __('statuses.' . $this->value . '.label'),
        };
    }

    public function getNotes(): string
    {
        return match ($this) {
            self::WaitingForProcess => __('statuses.' . $this->value . '.notes'),
            self::PartiallyProcessed => __('statuses.' . $this->value . '.notes'),
            self::FullyProcessed => __('statuses.' . $this->value . '.notes'),
            self::Processed => __('statuses.' . $this->value . '.notes'),
            self::Rejected => __('statuses.' . $this->value . '.notes'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::WaitingForProcess => '#F4B400',
            self::PartiallyProcessed => '#2563FF',
            self::FullyProcessed => '#22C55E',
            self::Processed => '#105a2b',
            self::Rejected => '#F43F5E',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::WaitingForProcess => 'bi-clock-history',
            self::PartiallyProcessed => 'bi-arrow-repeat',
            self::FullyProcessed => 'bi-download',
            self::Processed => 'bi-check-circle-fill',
            self::Rejected => 'bi-x-circle-fill',
        };
    }
}
