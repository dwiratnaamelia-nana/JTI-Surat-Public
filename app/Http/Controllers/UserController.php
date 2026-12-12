<?php

namespace App\Http\Controllers;

use App\Enums\Status;
use App\Services\NotificationService;
use App\Services\StudentService;
use App\Services\StudyProgramService;
use App\Services\SubmissionService;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    private UserService $userService;
    private StudentService $studentService;
    private StudyProgramService $studyProgramService;
    private SubmissionService $submissionService;
    private NotificationService $notificationService;

    public function __construct()
    {
        $this->userService = new UserService();
        $this->studentService = new StudentService();
        $this->studyProgramService = new StudyProgramService();
        $this->submissionService = new SubmissionService();
        $this->notificationService = new NotificationService();
    }

    public function dashboard(Request $request)
    {
        $payload = $request->all();
        $perPage = data_get($payload, 'per_page', 5);
        $columns = data_get($payload, 'columns', ['*']);
        $pageName = data_get($payload, 'page_name', 'page');
        $page = data_get($payload, 'page', 1);
        $search = $request->input('search');
        $userId = Auth::id();
        $student = $this->studentService->getByUserId($userId);
        $submissionModel = $this->submissionService->repository->model;
        $submissions_latest = $submissionModel
            ->select([
                'submissions.*',
                'lecturers.name as lecturer_name',
            ])
            ->join('lecturers', 'lecturers.id', '=', 'submissions.lecturer_id')
            ->where('student_id', $student->id)
            ->orderBy('submissions.created_at', 'desc')
            ->paginate($perPage, $columns, $pageName, $page);
        $submissionsRank = $submissionModel
            ->where('student_id', $student->id)
            ->selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->orderByDesc('total')
            ->get();
        $notifications = $this->notificationService->repository->model
            ->select([
                'notifications.*',
            ])
            ->where('model_id', $userId)
            ->whereNull('read_at')
            ->orderBy('created_at', 'desc')
            ->paginate(5);
        $statusCounts = $submissionModel->selectRaw('status, COUNT(*) as total')
            ->where('student_id', $student->id)
            ->groupBy('status')
            ->pluck('total', 'status');
        return view(
            'app.dashboard',
            [
                'notifications' => $notifications,
                'submissions_latest' => $submissions_latest,
                'submissions_rank' => $submissionsRank,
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

    public function profile(Request $request)
    {
        $user = $this->userService->repository->model->with('student.studyProgram')->where('id', Auth::id())->first();
        return view('app.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $payload = $request->all();
        unset($payload['role']);
        $this->userService->update(Auth::id(), $payload);
        return redirect()->route('profile')->with(['success' => 'Profil berhasil diperbarui.']);
    }
}
