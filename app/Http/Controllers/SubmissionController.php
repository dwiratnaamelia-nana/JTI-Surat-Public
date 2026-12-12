<?php

namespace App\Http\Controllers;

use App\Enums\NotificationType;
use App\Enums\Status;
use App\Enums\UserRole;
use App\Exceptions\NotFound;
use App\Http\Controllers\Controller;
use App\Services\LecturerService;
use App\Services\StudentService;
use App\Services\SubmissionService;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\AdminSubmissionCreated;
use App\Services\NotificationService;

class SubmissionController extends Controller
{
    private SubmissionService $submissionService;
    private StudentService $studentService;
    private LecturerService $lecturerService;
    private UserService $userService;
    private NotificationService $notificationService;

    public function __construct()
    {
        $this->submissionService = new SubmissionService();
        $this->studentService = new StudentService();
        $this->lecturerService = new LecturerService();
        $this->userService = new UserService();
        $this->notificationService = new NotificationService();
    }

    /**
     * Display a listing of the resource.
     */
    public function suratSaya(Request $request)
    {
        $payload = $request->all();
        $perPage = data_get($payload, 'per_page', 15);
        $columns = data_get($payload, 'columns', ['*']);
        $pageName = data_get($payload, 'page_name', 'page');
        $page = data_get($payload, 'page', 1);
        $search = $request->input('search');
        $statuses = array_filter(explode(",", $request->input('status')));
        $student = $this->studentService->getByUserId(Auth::id());
        $submissionModel = $this->submissionService->repository->model;
        // $submissions = $submissionModel
        // ->when($statuses, function ($q) use ($statuses) {
        //     $q->whereIn('submissions.status', $statuses);
        // })->where('student_id', $student->id)->orderBy('submissions.updated_at', 'desc')->paginate($perPage, $columns, $pageName, $page);
        $submissions = $submissionModel->where('student_id', $student->id)
            ->when($statuses, function ($q) use ($statuses) {
                $q->whereIn('submissions.status', $statuses);
            })
            ->get();
        $statusCounts = $submissionModel->selectRaw('status, COUNT(*) as total')
            ->where('student_id', $student->id)
            ->groupBy('status')
            ->pluck('total', 'status');
        return view(
            'app.surat-saya',
            [
                'submissions' => $submissions,
                'submissions_status_summary' => array_map(function ($case) use ($statusCounts) {
                    return [
                        'label' => $case->getLabel(),
                        'count' => $statusCounts->get($case->value, 0),
                        'color' => $case->getColor(),
                        'icon'  => $case->getIcon(),
                    ];
                }, Status::cases()),
            ]
        );
    }

    public function ajukanSurat(Request $request)
    {
        return view('app.ajukan-surat', [
            'types' => $this->submissionService->getTypeLabels(),
        ]);
    }

    public function pengajuan(Request $request, $type)
    {
        $type = $this->checkType($type);
        $lecturers = $this->lecturerService->repository->model
            ->select([
                'lecturers.*',
            ])
            ->orderBy('lecturers.name', 'asc')
            ->get();
        $userStudent = $this->studentService->getByUserId(Auth::id());
        $students = $this->studentService->repository->model
            ->select([
                'students.*',
                'users.name',
                'users.email',
                'users.phone',
                'study_programs.name as study_program_name',
            ])
            ->join('study_programs', 'study_programs.id', '=', 'students.study_program_id')
            ->join('users', 'users.id', '=', 'students.user_id')
            ->where('students.study_program_id', $userStudent->study_program_id)
            ->orderBy('students.updated_at', 'desc')
            ->orderBy('users.updated_at', 'desc')
            ->get();
        return view(
            'app.pengajuan',
            [
                'lecturers' => $lecturers,
                'students' => $students,
                'userStudent' => $userStudent,
                'type' => $type,
                'typesHasDate' => $this->submissionService->typesHasDate,
                'typesHasResearchTitle' => $this->submissionService->typesHasResearchTitle,
                'placements' => $this->submissionService->getPlacementLabels(),
            ]
        );
    }

    /**
     * Create a newly created resource in storage.
     */
    public function pengajuanSubmit(Request $request, $type)
    {
        $payload = $request->all();
        $payload['type'] = $this->checkType($type);
        $userId = Auth::id();
        $student = $this->studentService->repository->model->with(['user', 'studyProgram'])->where('user_id', $userId)->first();
        $studentUser = $student->user;
        $studyProgram = $student->studyProgram;
        $payload['student_id'] = $student->id;
        $payload['study_program_id'] = $student->study_program_id;
        $payload['status'] = Status::WaitingForProcess->value; // Status awal
        $payload['notes'] = Status::WaitingForProcess->getNotes(); // Notes awal
        $counter = ($student->submission_counter ?? 0) + 1;
        $payload['number'] = $this->submissionService->generateNumber($userId, $counter, now());
        $membersPayload = $payload['members'] ?? [];
        if (!in_array($student->id, $membersPayload)) {
            $payload['members'][] = $student->id;
        }
        $submission = $this->submissionService->create($payload);
        $student->submission_counter = $counter;
        $student->save();
        $this->userService->repository->model
        ->where('role', UserRole::Admin->value)
        ->where('study_program_id', $student->study_program_id)
            ->chunk(10, function ($users) use ($submission, $studentUser, $studyProgram) {
                foreach ($users as $user) {
                    $redirectUrl = route('admin.pengajuan.detailPengajuanSurat', ['number' => $submission->number]);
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
                            'redirect_url' => $redirectUrl,
                        ],
                    ]);
                    Mail::to($user->email)->send(new AdminSubmissionCreated([
                        'admin_name' => $user->name,
                        'user_name' => $studentUser->name,
                        'study_program_name' => $studyProgram->name,
                        'type_label' => $submission->type_label,
                        'number' => $submission->number,
                        'redirect_url' => $redirectUrl,
                    ]));
                }
                sleep(1);
            });
        return redirect()->route('pengajuan.detail-surat', ['number' => $submission->number])->with([
            'success' => 'Pengajuan berhasil dibuat.',
            'submission' => $submission,
        ]);
    }

    /**
     * Show the specified resource.
     */
    public function detailSurat(Request $request, $number)
    {
        $notificationId = $request->input('nid');
        if (!blank($notificationId)) {
            $notification = $this->notificationService->get($notificationId, false);
            if ($notification) {
                $notification->read_at = now();
                $notification->save();
            }
        }
        $student = $this->studentService->getByUserId(Auth::id());
        $submission = $this->submissionService->repository->model
            ->with(['lecturer', 'members.studyProgram', 'members.user'])
            ->where('student_id', $student->id)
            ->where('number', $number)
            ->first();
        if (!$submission) {
            // throw new NotFound($this->submissionService->repository->name);
            return abort(404);
        }
        return view(
            'app.detail-surat',
            [
                'submission' => $submission,
                'typesHasDate' => $this->submissionService->typesHasDate,
                'typesHasResearchTitle' => $this->submissionService->typesHasResearchTitle,
            ]
        );
    }

    private function checkType($type)
    {
        if (!in_array($type, $this->submissionService->types)) {
            // throw new NotFound();
            return abort(404);
        }
        return $type;
    }
}
