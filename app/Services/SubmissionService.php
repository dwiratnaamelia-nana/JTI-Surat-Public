<?php

namespace App\Services;

use App\Enums\Placement;
use App\Enums\Status;
use App\Enums\SubmissionType;
use App\Exceptions\NotFound;
use App\Helpers\Repository;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\Submission;
use App\Models\StudyProgram;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class SubmissionService
{
    public Repository $repository;
    public User $model_user;
    public StudyProgram $model_studyProgram;
    public Student $model_student;
    public Lecturer $model_lecturer;
    public array $types;
    public array $placements;
    public array $statuses;
    public array $typesHasDate;
    public array $typesHasResearchTitle;

    public function __construct()
    {
        $this->repository = new Repository(new Submission());
        $this->model_user = new User();
        $this->model_studyProgram = new StudyProgram();
        $this->model_student = new Student();
        $this->model_lecturer = new Lecturer();
        $this->types = array_column(SubmissionType::cases(), 'value');
        $this->placements = array_column(Placement::cases(), 'value');
        $this->statuses = array_map(
            fn($s) => $s->value,
            [
                Status::WaitingForProcess, // student submit pengajuan
                Status::PartiallyProcessed, // admin memproses pengajuan
                Status::FullyProcessed, // admin cetak surat; student bisa ambil
                Status::Processed, // surat sudah diambil student; pengajuan selesai
                Status::Rejected // pengajuan ditolak
            ]
        );
        $this->typesHasDate = array_filter($this->types, fn($type) => $type != SubmissionType::Internship->value);
        $this->typesHasResearchTitle = array_filter($this->types, fn($type) => in_array($type, [SubmissionType::ResearchObservasion->value, SubmissionType::FinalProject->value]));
    }

    public function get(?string $id, bool $throwNotFound = true)
    {
        return $this->repository->getById($id, $throwNotFound);
    }

    public function create(array $payload, bool $refetch = true)
    {
        $data = $this->validate($payload);
        $submission = $this->repository->create($data);
        $members = $data['members'] ?? [];
        if ($members) {
            $pivotData = [];
            foreach ($members as $id) {
                $pivotData[$id] = ['id' => uuid()];
            }
            $submission->members()->sync($pivotData);
        }
        return $refetch ? $this->get($submission->id) : null;
    }

    public function update(Submission|string $submission, array $payload, bool $refetch = true)
    {
        $submission = $submission instanceof Submission ? $submission : $this->get($submission);
        $data = $this->validate($payload, $submission);
        $submission = $this->repository->update($submission, $data);
        $members = $data['members'] ?? [];
        if ($members) {
            $pivotData = [];
            foreach ($members as $id) {
                $pivotData[$id] = ['id' => uuid()];
            }
            $submission->members()->sync($pivotData);
        }
        return $refetch ? $this->get($submission->id) : null;
    }

    public function delete(Submission|string $submission)
    {
        $submission = $submission instanceof Submission ? $submission : $this->get($submission);
        return $this->repository->delete($submission);
    }

    public function getByNumber(string $number, bool $throwNotFound = true)
    {
        $submission = $this->repository->model->where('number', $number)->first();
        if (!$submission && $throwNotFound) {
            throw new NotFound($this->repository->name);
        }
        return $submission;
    }

    private function validate(array $payload, ?Submission $submission = null)
    {
        $table = $this->repository->model->getTable();
        $studyProgramsTable = $this->model_studyProgram->getTable();
        $studentsTable = $this->model_student->getTable();
        $lecturersTable = $this->model_lecturer->getTable();
        $usersTable = $this->model_user->getTable();
        $create = !$submission;
        return $this->repository->validate($payload, [
            'student_id' => [$create ? 'required' : null, Rule::exists($studentsTable, 'id')],
            'lecturer_id' => [$create ? 'required' : null, Rule::exists($lecturersTable, 'id')],
            'study_program_id' => [$create ? 'required' : null, Rule::exists($studyProgramsTable, 'id')],
            'research_title' => ['nullable', 'required_if:type,' . implode(',', $this->typesHasResearchTitle), 'string', 'max:255'],
            'recipient_name' => ['nullable', 'string', 'max:60'],
            'partner_name' => ['required', 'string', 'max:60'],
            'number' => [$create ? 'required' : null, 'string', 'max:40', Rule::unique($table)->when(!$create, fn($q) => $q->ignore($submission->id))],
            'type' => [$create ? 'required' : null, 'string', 'max:40', 'in:' . implode(',', $this->types)],
            'date' => ['nullable', $create ? 'required_if:type,' . implode(',', $this->typesHasDate) : null, 'date'],
            'start_date' => ['nullable', $create ? 'required_if:type,' . SubmissionType::Internship->value : null, 'date', 'lte:end_date'],
            'end_date'   => ['nullable', $create ? 'required_if:type,' . SubmissionType::Internship->value : null, 'date', 'gte:start_date'],
            'placement' => [$create ? 'required' : null, 'string', 'max:40', 'in:' . implode(',', $this->placements)],
            'address' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'reviewer_id' => ['nullable', Rule::exists($usersTable, 'id')],
            'notes' => ['nullable', 'string'],
            'status' => [$create ? 'required' : null, 'string', 'max:40', 'in:' . implode(',', $this->statuses)],
            'members' => [
                'list',
                Rule::exists($studentsTable, 'id')->where('study_program_id', $payload['study_program_id'] ?? $submission?->study_program_id),
            ],
        ]);
    }

    public function getTypeLabels()
    {
        $types = [];
        foreach ($this->types as $type) {
            $typeEnum = SubmissionType::tryFrom($type)?->getLabel();
            if ($typeEnum) $types[$type] = $typeEnum;
        }
        return $types;
    }

    public function getPlacementLabels()
    {
        $placements = [];
        foreach ($this->placements as $placement) {
            $placementEnum = Placement::tryFrom($placement)?->getLabel();
            if ($placementEnum) $placements[$placement] = $placementEnum;
        }
        return $placements;
    }

    public function getStatusLabels()
    {
        $statuses = [];
        foreach ($this->statuses as $status) {
            $statusEnum = Status::tryFrom($status)?->getLabel();
            if ($statusEnum) $statuses[$status] = $statusEnum;
        }
        return $statuses;
    }

    public function generateNumber($userId, $counter = null, ?string $date = null)
    {
        $format = 'SR' . $userId . '{Y}{m}{d}{counter}';
        $counterDigit = 3;
        $dateUsed = Carbon::parse($date) ?? now();
        $romanMonths = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $counterPlaceholder = $counter
            ? str_pad($counter, $counterDigit, '0', STR_PAD_LEFT)
            : implode('', range(0, $counterDigit - 1));
        return strtr($format, [
            '{Y}' => date('Y', strtotime($dateUsed)),
            '{y}' => date('y', strtotime($dateUsed)),
            '{m}' => date('m', strtotime($dateUsed)),
            '{roman}' => $romanMonths[date('m', strtotime($dateUsed)) - 1],
            '{d}' => date('d', strtotime($dateUsed)),
            '{counter}' => $counterPlaceholder,
        ]);
    }
}
