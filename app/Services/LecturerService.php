<?php

namespace App\Services;

use App\Helpers\Repository;
use App\Models\Lecturer;
use App\Models\StudyProgram;
// use App\Models\User;
use Illuminate\Validation\Rule;

class LecturerService
{
    public Repository $repository;
    // public User $model_user;
    public StudyProgram $model_studyProgram;

    public function __construct()
    {
        $this->repository = new Repository(new Lecturer());
        // $this->model_user = new User();
        $this->model_studyProgram = new StudyProgram();
    }

    public function get(?string $id, bool $throwNotFound = true)
    {
        return $this->repository->getById($id, $throwNotFound);
    }

    public function create(array $payload, bool $refetch = true)
    {
        $data = $this->validate($payload);
        $lecturer = $this->repository->create($data);
        return $refetch ? $this->get($lecturer->id) : null;
    }

    public function update(Lecturer|string $lecturer, array $payload, bool $refetch = true)
    {
        $lecturer = $lecturer instanceof Lecturer ? $lecturer : $this->get($lecturer);
        $data = $this->validate($payload, $lecturer);
        $lecturer = $this->repository->update($lecturer, $data);
        return $refetch ? $this->get($lecturer->id) : null;
    }

    public function delete(Lecturer|string $lecturer)
    {
        $lecturer = $lecturer instanceof Lecturer ? $lecturer : $this->get($lecturer);
        return $this->repository->delete($lecturer);
    }

    private function validate(array $payload, ?Lecturer $lecturer = null)
    {
        $table = $this->repository->model->getTable();
        // $usersTable = $this->model_user->getTable();
        $studyProgramsTable = $this->model_studyProgram->getTable();
        $create = !$lecturer;
        return $this->repository->validate($payload, [
            // 'user_id' => [
            //     $create ? 'required' : null,
            //     Rule::exists($usersTable, 'id')->withoutTrashed(),
            // ],
            'study_program_id' => [
                $create ? 'required' : null,
                Rule::exists($studyProgramsTable, 'id'),
            ],
            'number' => [
                $create ? 'required' : null,
                'string',
                'max:40',
                Rule::unique($table)->when(!$create, fn($q) => $q->ignore($lecturer->id)),
            ],
            'name' => [$create ? 'required' : null, 'string', 'max:255'],
            'email' => [
                $create ? 'required' : null,
                'email',
                'max:125',
                Rule::unique($table)
                    ->when($lecturer, fn($q) => $q->ignore($lecturer->id)),
            ],
            'phone' => ['nullable', 'string', 'max:25'],
        ]);
    }
}
