<?php

namespace App\Services;

use App\Exceptions\NotFound;
use App\Helpers\Repository;
use App\Models\Student;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Validation\Rule;

class StudentService
{
    public Repository $repository;
    public User $model_user;
    public StudyProgram $model_studyProgram;

    public function __construct()
    {
        $this->repository = new Repository(new Student());
        $this->model_user = new User();
        $this->model_studyProgram = new StudyProgram();
    }

    public function get(?string $id, bool $throwNotFound = true)
    {
        return $this->repository->getById($id, $throwNotFound);
    }

    public function create(array $payload, bool $refetch = true)
    {
        $data = $this->validate($payload);
        $student = $this->repository->create($data);
        return $refetch ? $this->get($student->id) : null;
    }

    public function update(Student|string $student, array $payload, bool $refetch = true)
    {
        $student = $student instanceof Student ? $student : $this->get($student);
        $data = $this->validate($payload, $student);
        $student = $this->repository->update($student, $data);
        return $refetch ? $this->get($student->id) : null;
    }

    public function delete(Student|string $student)
    {
        $student = $student instanceof Student ? $student : $this->get($student);
        return $this->repository->delete($student);
    }

    public function getByUserId(string $userId, bool $throwNotFound = true)
    {
        $student = $this->repository->model->where('user_id', $userId)->first();
        if (!$student && $throwNotFound) {
            throw new NotFound($this->repository->name);
        }
        return $student;
    }

    private function validate(array $payload, ?Student $student = null)
    {
        $table = $this->repository->model->getTable();
        $usersTable = $this->model_user->getTable();
        $studyProgramsTable = $this->model_studyProgram->getTable();
        $create = !$student;
        return $this->repository->validate($payload, [
            'user_id' => [
                $create ? 'required' : null,
                Rule::exists($usersTable, 'id'),
            ],
            'study_program_id' => [
                $create ? 'required' : null,
                Rule::exists($studyProgramsTable, 'id'),
            ],
            'number' => [
                $create ? 'required' : null,
                'string',
                'max:40',
                Rule::unique($table)->when(!$create, fn($q) => $q->ignore($student->id)),
            ],
        ]);
    }
}
