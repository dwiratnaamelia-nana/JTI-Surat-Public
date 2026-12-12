<?php

namespace App\Services;

use App\Enums\VerificationType;
use App\Exceptions\NotFound;
use App\Helpers\Repository;
use App\Models\Verification;

class VerificationService
{
    public array $verificationTypes;
    public Repository $repository;

    public function __construct()
    {
        $this->verificationTypes = array_column(VerificationType::cases(), 'value');
        $this->repository = new Repository(new Verification());
    }

    public function get(?string $id, bool $throwNotFound = true)
    {
        return $this->repository->getById($id, $throwNotFound);
    }

    public function create(array $payload, bool $refetch = true)
    {
        $data = $this->validate($payload);
        $verification = $this->repository->create($data);
        return $refetch ? $this->get($verification->id) : null;
    }

    public function update(Verification|string $verification, array $payload, bool $refetch = true)
    {
        $verification = $verification instanceof Verification ? $verification : $this->get($verification);
        $data = $this->validate($payload, $verification);
        $verification = $this->repository->update($verification, $data);
        return $refetch ? $this->get($verification->id) : null;
    }

    public function getModelVerification(string $modelId, VerificationType $type, string $code, bool $throwNotFound = true)
    {
        $verification = $this->repository->model
            ->where('model_id', $modelId)
            ->where('type', $type->value)
            ->where('code', $code)
            ->first();
        if (!$verification && $throwNotFound) {
            throw new NotFound($this->repository->model->getTable());
        }
        return $verification;
    }

    private function validate(array $payload, ?Verification $verification = null)
    {
        $create = !$verification;
        return $this->repository->validate($payload, [
            'id' => [$create ? 'required' : null, 'string', 'max:40'],
            'type' => [$create ? 'required' : null, 'string', 'max:40', 'in:' . implode(',', $this->verificationTypes)],
            'model_id' => [
                'required',
                'regex:/^(\d+|[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[1-5][0-9a-fA-F]{3}-[89abAB][0-9a-fA-F]{3}-[0-9a-fA-F]{12})$/'
            ],
            'code' => [$create ? 'required' : null, 'string', 'max:125'],
            'data' => ['nullable', 'array'],
            'verified_at' => ['nullable', 'date'],
            'created_at' => ['nullable', 'date'],
            'updated_at' => ['nullable', 'date'],
        ]);
    }
}
