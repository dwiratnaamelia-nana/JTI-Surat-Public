<?php

namespace App\Services;

use App\Enums\NotificationType;
use App\Exceptions\NotFound;
use App\Helpers\Repository;
use App\Models\Notification;

class NotificationService
{
    public array $notificationTypes;
    public Repository $repository;

    public function __construct()
    {
        $this->notificationTypes = array_column(NotificationType::cases(), 'value');
        $this->repository = new Repository(new Notification());
    }

    public function get(?string $id, bool $throwNotFound = true)
    {
        return $this->repository->getById($id, $throwNotFound);
    }

    public function create(array $payload, bool $refetch = true)
    {
        $data = $this->validate($payload);
        $notification = $this->repository->create($data);
        return $refetch ? $this->get($notification->id) : null;
    }

    public function update(Notification|string $notification, array $payload, bool $refetch = true)
    {
        $notification = $notification instanceof Notification ? $notification : $this->get($notification);
        $data = $this->validate($payload, $notification);
        $notification = $this->repository->update($notification, $data);
        return $refetch ? $this->get($notification->id) : null;
    }

    public function delete(Notification|string $notification)
    {
        $notification = $notification instanceof Notification ? $notification : $this->get($notification);
        return $this->repository->delete($notification);
    }

    private function validate(array $payload, ?Notification $notification = null)
    {
        $create = !$notification;
        return $this->repository->validate($payload, [
            'id' => [$create ? 'required' : null, 'string', 'max:40'],
            'type' => [$create ? 'required' : null, 'string', 'max:40', 'in:' . implode(',', $this->notificationTypes)],
            'model_id' => [
                'required',
                'regex:/^(\d+|[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[1-5][0-9a-fA-F]{3}-[89abAB][0-9a-fA-F]{3}-[0-9a-fA-F]{12})$/'
            ],
            'data' => ['nullable', 'array'],
            'read_at' => ['nullable', 'date'],
            'created_at' => ['nullable', 'date'],
            'updated_at' => ['nullable', 'date'],
        ]);
    }
}
