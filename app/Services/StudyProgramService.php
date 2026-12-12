<?php

namespace App\Services;

use App\Helpers\Repository;
use App\Models\StudyProgram;
use Illuminate\Validation\Rule;

class StudyProgramService
{
    public Repository $repository;

    public function __construct()
    {
        $this->repository = new Repository(new StudyProgram());
    }

    public function get(?string $id, bool $throwNotFound = true)
    {
        return $this->repository->getById($id, $throwNotFound);
    }

    public function create(array $payload, bool $refetch = true)
    {
        $data = $this->validate($payload);
        $studyProgram = $this->repository->create($data);
        return $refetch ? $this->get($studyProgram->id) : null;
    }

    public function update(StudyProgram|string $studyProgram, array $payload, bool $refetch = true)
    {
        $studyProgram = $studyProgram instanceof StudyProgram ? $studyProgram : $this->get($studyProgram);
        $data = $this->validate($payload, $studyProgram);
        $studyProgram = $this->repository->update($studyProgram, $data);
        return $refetch ? $this->get($studyProgram->id) : null;
    }

    public function delete(StudyProgram|string $studyProgram)
    {
        $studyProgram = $studyProgram instanceof StudyProgram ? $studyProgram : $this->get($studyProgram);
        return $this->repository->delete($studyProgram);
    }

    private function validate(array $payload, ?StudyProgram $studyProgram = null)
    {
        $table = $this->repository->model->getTable();
        $create = !$studyProgram;
        return $this->repository->validate($payload, [
            'code' => [
                $create ? 'required' : null,
                'string',
                'max:40',
                Rule::unique($table)->when(!$create, fn($q) => $q->ignore($studyProgram->id)),
            ],
            'name' => [
                $create ? 'required' : null,
                'string',
                'max:60',
            ],
        ]);
    }
}
