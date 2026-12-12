<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Exceptions\NotFound;
use App\Helpers\Repository;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public Repository $repository;
    public array $roles;

    public function __construct()
    {
        $this->repository = new Repository(new User());
        $this->roles = array_column(UserRole::cases(), 'value');
    }

    public function get(?string $id, bool $throwNotFound = true)
    {
        return $this->repository->getById($id, $throwNotFound);
    }

    public function create(array $payload, bool $refetch = true)
    {
        $data = $this->validate($payload);
        $data['password'] = Hash::make($data['password']);
        $user = $this->repository->create($data);
        return $refetch ? $this->get($user->id) : null;
    }

    public function update(User|string $user, array $payload, bool $refetch = true)
    {
        $user = $user instanceof User ? $user : $this->get($user);
        $data = $this->validate($payload, $user);
        $password = $data['password'] ?? null;
        if ($password) {
            $data['password'] = Hash::make($data['password']);
        }
        $user = $this->repository->update($user, $data);
        return $refetch ? $this->get($user->id) : null;
    }

    public function delete(User|string $user)
    {
        $user = $user instanceof User ? $user : $this->get($user);
        return $this->repository->delete($user);
    }

    public function getByEmail(string $email, bool $throwNotFound = true)
    {
        $user = $this->repository->model->where('email', $email)->first();
        if (!$user && $throwNotFound) {
            throw new NotFound($this->repository->name);
        }
        return $user;
    }

    private function validate(array $payload, ?User $user = null)
    {
        $table = $this->repository->model->getTable();
        $create = !$user;
        return $this->repository->validate($payload, [
            'name' => [$create ? 'required' : null, 'string', 'max:255'],
            'email' => [
                $create ? 'required' : null,
                'email',
                'max:125',
                Rule::unique($table)
                    ->when($user, fn($q) => $q->ignore($user->id)),
            ],
            'phone' => ['nullable', 'string', 'max:25'],
            'email_verified_at' => ['nullable', 'date'],
            'password' => [$create ? 'required' : null, 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:40', 'in:' . implode(',', $this->roles)],
            'study_program_id' => ['nullable', 'integer', 'exists:study_programs,id'],
            ]);
    }
}
