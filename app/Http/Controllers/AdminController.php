<?php

namespace App\Http\Controllers;

use App\Enums\NotificationType;
use App\Enums\Status;
use App\Enums\SubmissionType;
use App\Mail\UserSubmissionRejected;
use App\Mail\UserSubmissionOnProcess;
use App\Mail\UserSubmissionPrinted;
use App\Services\NotificationService;
use App\Services\StudentService;
use App\Services\SubmissionService;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\View;

class AdminController extends Controller
{
    private UserService $userService;
    private SubmissionService $submissionService;
    private NotificationService $notificationService;

    public function __construct()
    {
        $this->userService = new UserService();
        $this->submissionService = new SubmissionService();
        $this->notificationService = new NotificationService();
    }

    private function getStudyProgramIds()
    {
        $studyProgramId = Auth::user()->study_program_id;

        // Jika Admin Internasional
            if ($studyProgramId == 4) {
            return [4, 6, 7];
        }

        // Admin prodi lainnya
        return [$studyProgramId];
    }

    private function applySubmissionSearch($query, $search)
{
    $searchLower = strtolower($search);

    $typeMap = [
        SubmissionType::Internship->value => [
            'praktik', 'praktik kerja', 'praktik kerja lapangan', 'pkl'
        ],
        SubmissionType::ResearchObservasion->value => [
            'observasi', 'penelitian', 'observasi penelitian'
        ],
        SubmissionType::FinalProject->value => [
            'tugas akhir', 'ta', 'skripsi'
        ],
        SubmissionType::SubjectEnrollment->value => [
            'mata kuliah', 'mk', 'pendaftaran mata kuliah'
        ],
    ];

    $query->where(function ($q) use ($search, $searchLower, $typeMap) {

        foreach ($typeMap as $type => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($keyword, $searchLower) || str_contains($searchLower, $keyword)) {
                    $q->orWhere('submissions.type', $type);
                    break;
                }
            }
        }

        $q->orWhere('users.name', 'like', "%{$search}%")
            ->orWhere('submissions.partner_name', 'like', "%{$search}%")
            ->orWhere('lecturers.name', 'like', "%{$search}%");
    });
}
    
    public function adminDashboard(Request $request)
    {
        $payload = $request->all();
        $perPage = data_get($payload, 'per_page', 5);
        $columns = data_get($payload, 'columns', ['*']);
        $pageName = data_get($payload, 'page_name', 'page');
        $page = data_get($payload, 'page', 1);
        $search = $request->input('search');
        $studyProgramIds = $this->getStudyProgramIds();
        $submissionModel = $this->submissionService->repository->model;
        $submissions_latest = $submissionModel
            ->select([
                'submissions.*',
                'study_programs.name as study_program_name',
                'lecturers.name as lecturer_name',
                'users.name as student_user_name',
            ])
            ->join('study_programs', 'study_programs.id', '=', 'submissions.study_program_id')
            ->join('lecturers', 'lecturers.id', '=', 'submissions.lecturer_id')
            ->join('students', 'students.id', '=', 'submissions.student_id')
            ->join('users', 'users.id', '=', 'students.user_id')
            ->whereIn('submissions.study_program_id', $studyProgramIds)
            ->whereNotIn('submissions.status', [Status::FullyProcessed->value, Status::Processed->value, Status::Rejected->value])
            ->orderBy('submissions.created_at', 'desc')
            ->paginate($perPage, $columns, $pageName, $page);
        $submissionsRank = $submissionModel
            ->whereIn('study_program_id', $studyProgramIds)
            ->selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->orderByDesc('total')
            ->get();
        $notifications = $this->notificationService->repository->model
            ->select([
                'notifications.*',
            ])
            ->where('model_id', Auth::id())
            ->whereNull('read_at')
            ->orderBy('created_at', 'desc')
            ->paginate(5);
        $statusCounts = $submissionModel
            ->whereIn('study_program_id', $studyProgramIds)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        return view(
            'admin.dashboard',
            [
                'notifications' => $notifications,
                'submissions_latest' => $submissions_latest,
                'submissions_rank' => $submissionsRank,
                'submissions_count' => $submissionModel
                    ->whereIn('study_program_id', $studyProgramIds)
                    ->count(),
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

    public function pengajuanMenunggu(Request $request)
    {
        $payload = $request->all();
        $perPage = data_get($payload, 'per_page', 5);
        $columns = data_get($payload, 'columns', ['*']);
        $pageName = data_get($payload, 'page_name', 'page');
        $page = data_get($payload, 'page', 1);
        $search = $request->input('search');
        $studyProgramIds = $this->getStudyProgramIds();
        $waitingSubmissions = $this->submissionService->repository->model
            ->select([
                'submissions.*',
                'users.name as student_user_name',
                'study_programs.name as study_program_name',
                'lecturers.name as lecturer_name',
            ])
            ->join('study_programs', 'study_programs.id', '=', 'submissions.study_program_id')
            ->join('lecturers', 'lecturers.id', '=', 'submissions.lecturer_id')
            ->join('students', 'students.id', '=', 'submissions.student_id')
            ->join('users', 'users.id', '=', 'students.user_id')
            ->whereIn('submissions.study_program_id', $studyProgramIds)
            ->when($search, fn($q) => $this->applySubmissionSearch($q, $search))
            ->where('submissions.status', Status::WaitingForProcess->value)
            ->orderBy('submissions.created_at', 'asc')
            ->paginate($perPage, $columns, $pageName, $page);
        return view('admin.pengajuan.menunggu', [
            'submissions' => $waitingSubmissions
        ]);
    }

   public function pengajuanDiproses(Request $request)
{
    $perPage = 5;
    $search = $request->input('search');
    $studyProgramIds = $this->getStudyProgramIds();

    $query = $this->submissionService->repository->model
        ->select([
            'submissions.*',
            'users.name as student_user_name',
            'study_programs.name as study_program_name',
            'lecturers.name as lecturer_name',
        ])
        ->join('study_programs', 'study_programs.id', '=', 'submissions.study_program_id')
        ->join('lecturers', 'lecturers.id', '=', 'submissions.lecturer_id')
        ->join('students', 'students.id', '=', 'submissions.student_id')
        ->join('users', 'users.id', '=', 'students.user_id')
        ->whereIn('submissions.study_program_id', $studyProgramIds)
        ->when($search, fn ($q) => $this->applySubmissionSearch($q, $search))
        ->where('submissions.status', Status::PartiallyProcessed->value)
        ->orderBy('submissions.created_at', 'asc');

    $partiallyProcessedSubmissions = $query->paginate($perPage);

    $partiallyProcessedSubmissions->withQueryString();

    return view('admin.pengajuan.diproses', [
        'submissions' => $partiallyProcessedSubmissions
    ]);
}

    public function pengajuanDapatDiambil(Request $request)
{
    $perPage = 5;
    $search = $request->input('search');
    $studyProgramIds = $this->getStudyProgramIds();

    $query = $this->submissionService->repository->model
        ->select([
            'submissions.*',
            'users.name as student_user_name',
            'study_programs.name as study_program_name',
            'lecturers.name as lecturer_name',
        ])
        ->join('study_programs', 'study_programs.id', '=', 'submissions.study_program_id')
        ->join('lecturers', 'lecturers.id', '=', 'submissions.lecturer_id')
        ->join('students', 'students.id', '=', 'submissions.student_id')
        ->join('users', 'users.id', '=', 'students.user_id')
        ->whereIn('submissions.study_program_id', $studyProgramIds)
        ->when($search, fn($q) => $this->applySubmissionSearch($q, $search))
        ->where('submissions.status', Status::FullyProcessed->value)
        ->orderBy('submissions.created_at', 'asc');

    $fullyProcessedSubmissions = $query->paginate($perPage);

    $fullyProcessedSubmissions->withQueryString();

    return view('admin.pengajuan.dapat-diambil', [
        'submissions' => $fullyProcessedSubmissions
    ]);
}
   public function pengajuanDitolak(Request $request)
{
    $perPage = 5;
    $search = $request->input('search');
    $studyProgramIds = $this->getStudyProgramIds();

    $query = $this->submissionService->repository->model
        ->select([
            'submissions.*',
            'users.name as student_user_name',
            'study_programs.name as study_program_name',
            'lecturers.name as lecturer_name',
        ])
        ->join('study_programs', 'study_programs.id', '=', 'submissions.study_program_id')
        ->join('lecturers', 'lecturers.id', '=', 'submissions.lecturer_id')
        ->join('students', 'students.id', '=', 'submissions.student_id')
        ->join('users', 'users.id', '=', 'students.user_id')
        ->whereIn('submissions.study_program_id', $studyProgramIds)
        ->when($search, fn($q) => $this->applySubmissionSearch($q, $search))
        ->where('submissions.status', Status::Rejected->value)
        ->orderBy('submissions.created_at', 'asc');

    $rejectedSubmissions = $query->paginate($perPage);

    $rejectedSubmissions->withQueryString();

    return view('admin.pengajuan.ditolak', [
        'submissions' => $rejectedSubmissions
    ]);
}

    public function pengajuanSelesai(Request $request)
{
    $perPage = 5;
    $search = $request->input('search');
    $studyProgramIds = $this->getStudyProgramIds();

    $query = $this->submissionService->repository->model
        ->select([
            'submissions.*',
            'users.name as student_user_name',
            'study_programs.name as study_program_name',
            'lecturers.name as lecturer_name',
        ])
        ->join('study_programs', 'study_programs.id', '=', 'submissions.study_program_id')
        ->join('lecturers', 'lecturers.id', '=', 'submissions.lecturer_id')
        ->join('students', 'students.id', '=', 'submissions.student_id')
        ->join('users', 'users.id', '=', 'students.user_id')
        ->whereIn('submissions.study_program_id', $studyProgramIds)
        ->when($search, fn($q) => $this->applySubmissionSearch($q, $search))
        ->where('submissions.status', Status::Processed->value)
        ->orderBy('submissions.created_at', 'asc');

    $processedSubmissions = $query->paginate($perPage);

    $processedSubmissions->withQueryString();

    return view('admin.pengajuan.selesai', [
        'submissions' => $processedSubmissions
    ]);

    }

    public function detailPengajuanSurat(Request $request, $number)
    {
        $notificationId = $request->input('nid');
        $studyProgramIds = $this->getStudyProgramIds();
        if (!blank($notificationId)) {
            $notification = $this->notificationService->get($notificationId, false);
            if ($notification) {
                $notification->read_at = now();
                $notification->save();
            }
        }
        $submission = $this->submissionService->repository->model
            ->with(['student.user', 'student.studyProgram', 'lecturer', 'members.studyProgram', 'members.user'])
            ->where('number', $number)
            ->whereIn('study_program_id', $studyProgramIds)
            ->first();
        if (!$submission) {
            // throw new NotFound($this->submissionService->repository->name);
            return abort(404);
        }
        if ($submission->status == Status::PartiallyProcessed->value) {
            return redirect()->route('admin.pengajuan.previewSurat', ['number' => $number]);
        }
        return view(
            'admin.pengajuan.detail-surat',
            [
                'submission' => $submission,
                'typesHasDate' => $this->submissionService->typesHasDate,
                'typesHasResearchTitle' => $this->submissionService->typesHasResearchTitle,
            ]
        );
    }

    public function tolakPengajuanSurat(Request $request, $number)
    {
        $payload = $request->all();
        $studyProgramIds = $this->getStudyProgramIds();
        $payload['reviewer_id'] = Auth::id();
        $submission = $this->submissionService->repository->model
            ->with(['student.user', 'student.studyProgram', 'lecturer', 'members.studyProgram', 'members.user'])
            ->where('number', $number)
            ->whereIn('study_program_id', $studyProgramIds)
            ->first();
        if (!$submission) {
            // throw new NotFound($this->submissionService->repository->name);
            return abort(404);
        }
        if ($submission->status != Status::WaitingForProcess->value) {
            // throw new Forbidden($this->submissionService->repository->name);
            return abort(403);
        }
        $submission->reviewer_id = $payload['reviewer_id'];
        $submission->status = Status::Rejected->value;
        $payload['notes'] ??= Status::Rejected->getNotes();
        $submission->notes = $payload['notes'];
        $submission->save();
        $this->notificationService->create([
            'id' => uuid(),
            'type' => NotificationType::UserSubmissionRejected->value,
            'model_id' => $submission->student->user->id,
            'data' => [
                'message' => __('mail.user_submission_rejected.notification_message', [
                    'type_label' => $submission->type_label
                ]),
                'status' => $submission->status,
                'redirect_url' => route('pengajuan.detail-surat', ['number' => $submission->number]),
            ],
        ]);
        Mail::to($submission->student->user->email)->send(new UserSubmissionRejected([
            'user_name' => $submission->student->user->name,
            'type_label' => $submission->type_label,
            'number' => $submission->number,
            'rejection_reason' => !blank($submission->notes) && $submission->notes != Status::tryFrom($submission->status)?->getNotes() ? $submission->notes : '-',
            'redirect_url' => route('pengajuan.detail-surat', ['number' => $submission->number]),
        ]));
        return redirect()->route('admin.pengajuan.menunggu')
            ->with(['info' => 'Data pengajuan ' . $submission->type_label . ' (#' . $submission->number . ') <strong>DITOLAK</strong>. <a href="' . route('admin.pengajuan.detailPengajuanSurat', ['number' => $submission->number]) . '" style="text-decoration:underline">Lihat Detail</a>']);
    }

    public function prosesPengajuanSurat(Request $request, $number)
    {
        $payload = $request->all();


        $studyProgramIds = $this->getStudyProgramIds();
        $payload['reviewer_id'] = Auth::id();
        $submission = $this->submissionService->repository->model
            ->with(['student.user', 'student.studyProgram', 'lecturer', 'members.studyProgram', 'members.user'])
            ->where('number', $number)
            ->whereIn('study_program_id', $studyProgramIds)
            ->first();

        if (
            $submission &&
            $submission->placement == 'internal' &&
            blank($request->internal_destination)
        ) {
            return back()
            ->withInput()
            ->with('error', 'Silakan pilih tujuan surat internal.');
        }
        if (!$submission) {
            // throw new NotFound($this->submissionService->repository->name);
            return abort(404);
        }
        if ($submission->status != Status::WaitingForProcess->value) {
            // throw new Forbidden($this->submissionService->repository->name);
            return abort(403);
        }
        $submission->reviewer_id = $payload['reviewer_id'];
        $submission->internal_destination = $request->internal_destination;
        $submission->status = Status::PartiallyProcessed->value;
        $submission->notes = Status::PartiallyProcessed->getNotes();
        $submission->save();
        $this->notificationService->create([
            'id' => uuid(),
            'type' => NotificationType::UserSubmissionOnProcess->value,
            'model_id' => $submission->student->user->id,
            'data' => [
                'message' => __('mail.user_submission_on_process.notification_message', [
                    'type_label' => $submission->type_label
                ]),
                'status' => $submission->status,
                'redirect_url' => route('pengajuan.detail-surat', ['number' => $submission->number]),
            ],
        ]);
        Mail::to($submission->student->user->email)->send(new UserSubmissionOnProcess([
            'user_name' => $submission->student->user->name,
            'type_label' => $submission->type_label,
            'number' => $submission->number,
            'redirect_url' => route('pengajuan.detail-surat', ['number' => $submission->number]),
        ]));
        return redirect()->route('admin.pengajuan.previewSurat', ['number' => $number]);
    }

    public function previewSurat(Request $request, $number)
    {
        $studyProgramIds = $this->getStudyProgramIds();
        $submission = $this->submissionService->repository->model
            ->with(['student.user', 'student.studyProgram', 'lecturer', 'members.studyProgram', 'members.user'])
            ->where('number', $number)
            ->whereIn('study_program_id', $studyProgramIds)
            ->first();
        if (!$submission) {
            // throw new NotFound($this->submissionService->repository->name);
            return abort(404);
        }
        if ($submission->status != Status::PartiallyProcessed->value) {
            // throw new Forbidden($this->submissionService->repository->name);
            return abort(403);
        }
        $view = 'admin.pengajuan.preview-surat.' . $submission->type;
        if (!View::exists($view)) {
            // throw new NotFound();
            return abort(404);
        }
        return view(
            $view,
            [
                'submission' => $submission,
                'typesHasDate' => $this->submissionService->typesHasDate,
                'typesHasResearchTitle' => $this->submissionService->typesHasResearchTitle,
            ]
        );
    }

    public function printSurat(Request $request, $number)
    {
        $studyProgramIds = $this->getStudyProgramIds();
        $submission = $this->submissionService->repository->model
            ->with(['student.user', 'student.studyProgram', 'lecturer', 'members.studyProgram', 'members.user'])
            ->where('number', $number)
            ->whereIn('study_program_id', $studyProgramIds)
            ->first();
        if (!$submission) {
            // throw new NotFound($this->submissionService->repository->name);
            return abort(404);
        }
        if ($submission->status != Status::PartiallyProcessed->value) {
            // throw new Forbidden($this->submissionService->repository->name);
            return abort(403);
        }
        $submission->status = Status::FullyProcessed->value;
        $submission->notes = Status::FullyProcessed->getNotes();
        $submission->save();
        $this->notificationService->create([
            'id' => uuid(),
            'type' => NotificationType::UserSubmissionPrinted->value,
            'model_id' => $submission->student->user->id,
            'data' => [
                'message' => __('mail.user_submission_printed.notification_message', [
                    'type_label' => $submission->type_label
                ]),
                'status' => $submission->status,
                'redirect_url' => route('pengajuan.detail-surat', ['number' => $submission->number]),
            ],
        ]);
        Mail::to($submission->student->user->email)->send(new UserSubmissionPrinted([
            'user_name' => $submission->student->user->name,
            'type_label' => $submission->type_label,
            'number' => $submission->number,
            'redirect_url' => route('pengajuan.detail-surat', ['number' => $submission->number]),
        ]));
        return redirect()->route('admin.pengajuan.diproses')
            ->with(['info' => 'Data pengajuan ' . $submission->type_label . ' (#' . $submission->number . ') telah <strong>DICETAK</strong>. <a href="' . route('admin.pengajuan.detailPengajuanSurat', ['number' => $submission->number]) . '" style="text-decoration:underline">Lihat Detail</a>']);
    }

    public function ambilSurat(Request $request, $number)
    {
        $studyProgramIds = $this->getStudyProgramIds();
        $submission = $this->submissionService->repository->model
            ->with(['student.user', 'student.studyProgram', 'lecturer', 'members.studyProgram', 'members.user'])
            ->where('number', $number)
            ->whereIn('study_program_id', $studyProgramIds)
            ->first();
        if (!$submission) {
            // throw new NotFound($this->submissionService->repository->name);
            return abort(404);
        }
        if ($submission->status != Status::FullyProcessed->value) {
            // throw new Forbidden($this->submissionService->repository->name);
            return abort(403);
        }
        $submission->status = Status::Processed->value;
        $submission->notes = Status::Processed->getNotes();
        $submission->save();
        return redirect()->route('admin.pengajuan.dapat-diambil')
            ->with(['info' => 'Data pengajuan ' . $submission->type_label . ' (#' . $submission->number . ') telah <strong>DIAMBIL</strong>. <a href="' . route('admin.pengajuan.detailPengajuanSurat', ['number' => $submission->number]) . '" style="text-decoration:underline">Lihat Detail</a>']);
    }

    public function adminProfile(Request $request)
    {
        $user = Auth::user();
        return view('admin.profile', compact('user'));
    }

    public function updateAdminProfile(Request $request)
    {
        $payload = $request->all();
        unset($payload['role']);
        $this->userService->update(Auth::id(), $payload);
        return redirect()->route('admin.profile')->with(['success' => 'Profil berhasil diperbarui.']);
    }
}
