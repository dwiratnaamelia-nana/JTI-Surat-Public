<?php

namespace Database\Seeders;

use App\Enums\NotificationType;
use App\Enums\Placement;
use App\Enums\Status;
use App\Enums\SubmissionType;
use App\Enums\UserRole;
use App\Mail\AdminSubmissionCreated;
use App\Mail\UserSubmissionOnProcess;
use App\Mail\UserSubmissionPrinted;
use App\Mail\UserSubmissionRejected;
use App\Services\NotificationService;
use App\Services\SubmissionService;
use App\Services\UserService;
use Faker\Factory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Mail;

class SubmissionSeeder extends Seeder
{
    public SubmissionService $submissionService;
    public NotificationService $notificationService;
    public UserService $userService;
    public $studyPrograms;
    public $admin;
    public $studentUsers;
    public $lecturers;

    public function __construct($studyPrograms, $admin, $studentUsers, $lecturers)
    {
        $this->submissionService = new SubmissionService();
        $this->notificationService = new NotificationService();
        $this->userService = new UserService();
        $this->studyPrograms = $studyPrograms;
        $this->admin = $admin;
        $this->studentUsers = collect($studentUsers);
        $this->lecturers = collect($lecturers);
    }

    /**
     * Run the database seeds.
     */
    public function run()
    {
        $faker = Factory::create('id_ID');
        $studentUser = $this->studentUsers->first();
        $lecturer = $this->lecturers->first();
        $student = $studentUser->student;
        $studyProgram = $student->studyProgram;
        $submissions = [];
        $now = now();
        for ($i = 0; $i < 10; $i++) {
            $type = $faker->randomElement(SubmissionType::cases())->value;
            $status = $faker->randomElement(Status::cases())->value;
            $date = null;
            $start_date = null;
            $end_date = null;
            if (in_array($type, $this->submissionService->typesHasDate)) {
                $date = now()->toDateString();
            }
            if ($type == SubmissionType::Internship->value) {
                $start_date = now()->toDateString();
                $end_date = now()->addDays(7)->toDateString();
            }
            $counter = ($student->submission_counter ?? 0) + 1;
            $payload = [
                'type' => $type,
                'lecturer_id' => $lecturer->id,
                'student_id' => $student->id,
                'study_program_id' => $student->study_program_id,
                'status' => $status,
                'notes' => $faker->randomElement([Status::tryFrom($status)?->getNotes(), $faker->sentence(3), $faker->sentence(5)]),
                'number' => $this->submissionService->generateNumber($studentUser->id, $counter, now()),
                'research_title' => $faker->sentence(5),
                'recipient_name' => $faker->name,
                'partner_name'   => $faker->company,
                'address'        => $faker->address,
                'description'    => $faker->sentence,
                'date'          => $date,
                'start_date'    => $start_date,
                'end_date'      => $end_date,
                'placement'      => $faker->randomElement(Placement::cases())->value,
            ];
            $submissions[] = $submission = $this->submissionService->create($payload);
            $members = $payload['members'] ?? [];
            if (!in_array($student->id, $members)) {
                $members[] = $student->id;
            }
            if ($members) {
                $pivotData = [];
                foreach ($members as $id) {
                    $pivotData[$id] = ['id' => uuid()];
                }
                $submission->members()->sync($pivotData);
            }
            $student->submission_counter = $counter;
            $student->save();
            if ($submission->status == Status::WaitingForProcess->value) {
                $this->userService->repository->model
                ->where('role', UserRole::Admin->value)
                ->where('study_program_id', $student->study_program_id)
                    ->chunk(10, function ($users) use ($submission, $studentUser, $studyProgram) {
                        foreach ($users as $user) {
                            $this->notificationService->create([
                                'id' => uuid(),
                                'type' => NotificationType::AdminSubmissionCreated->value,
                                'model_id' => $user->id,
                                'data' => [
                                    'message' => __('mail.admin_submission_created.notification_message', [
                                        'type_label' => $submission->type_label
                                    ]),
                                    'student_name' => $studentUser->name,
                                    'study_program_name' => $studyProgram->name,
                                    'redirect_url' => route('admin.pengajuan.detailPengajuanSurat', ['number' => $submission->number]),
                                ],
                            ]);
                        }
                        // sleep(1);
                    });
            }
            if ($status == Status::Rejected->value) {
                $this->notificationService->create([
                    'id' => uuid(),
                    'type' => NotificationType::UserSubmissionRejected->value,
                    'model_id' => $studentUser->id,
                    'data' => [
                        'message' => __('mail.user_submission_rejected.notification_message', [
                            'type_label' => $submission->type_label
                        ]),
                        'status' => $submission->status,
                        'redirect_url' => route('pengajuan.detail-surat', ['number' => $submission->number]),
                    ],
                ]);
            }
            if ($status == Status::PartiallyProcessed->value) {
                $this->notificationService->create([
                    'id' => uuid(),
                    'type' => NotificationType::UserSubmissionOnProcess->value,
                    'model_id' => $studentUser->id,
                    'data' => [
                        'message' => __('mail.user_submission_on_process.notification_message', [
                            'type_label' => $submission->type_label
                        ]),
                        'status' => $submission->status,
                        'redirect_url' => route('pengajuan.detail-surat', ['number' => $submission->number]),
                    ],
                ]);
            }
            if ($status == Status::FullyProcessed->value) {
                $this->notificationService->create([
                    'id' => uuid(),
                    'type' => NotificationType::UserSubmissionPrinted->value,
                    'model_id' => $studentUser->id,
                    'data' => [
                        'message' => __('mail.user_submission_printed.notification_message', [
                            'type_label' => $submission->type_label
                        ]),
                        'status' => $submission->status,
                        'redirect_url' => route('pengajuan.detail-surat', ['number' => $submission->number]),
                    ],
                ]);
            }
        }
        return $submissions;
    }
}
