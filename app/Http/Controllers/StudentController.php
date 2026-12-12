<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\UserResetPassword;
use App\Services\StudentService;
use App\Services\StudyProgramService;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class StudentController extends Controller
{
    private UserService $userService;
    private StudentService $studentService;
    private StudyProgramService $studyProgramService;

    public function __construct()
    {
        $this->userService = new UserService();
        $this->studentService = new StudentService();
        $this->studyProgramService = new StudyProgramService();
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $payload = $request->all();
        $perPage = data_get($payload, 'per_page', 15);
        $columns = data_get($payload, 'columns', ['*']);
        $pageName = data_get($payload, 'page_name', 'page');
        $page = data_get($payload, 'page', 1);
        $search = $request->input('search');
        $studyProgramId = auth()->user()->study_program_id;

        if ($studyProgramId == 4) {
            $studyProgramIds = [4, 6, 7];
        } else {
            $studyProgramIds = [$studyProgramId];
        }

        $mahasiswa = $this->studentService->repository->model
            ->select([
                'students.*',
                'users.name',
                'users.email',
                'users.phone',
                'study_programs.name as study_program_name',
            ])
            ->join('study_programs', 'study_programs.id', '=', 'students.study_program_id')
            ->join('users', 'users.id', '=', 'students.user_id')
            ->whereIn('students.study_program_id', $studyProgramIds)
            ->when($search, function ($q) use ($search) {
                $q->where('students.number', 'like', "%$search%")
                    ->orWhere('users.name', 'like', "%$search%")
                    ->orWhere('users.email', 'like', "%$search%");
            })
            ->orderBy('students.updated_at', 'desc')
            ->orderBy('users.updated_at', 'desc')
            ->paginate($perPage, $columns, $pageName, $page);
        $studyPrograms = $this->studyProgramService->repository->model
            ->select([
                'study_programs.*',
            ])
            ->orderBy('study_programs.name', 'asc')
            ->get();
        return view('admin.mahasiswa.index', compact('mahasiswa', 'studyPrograms'));
    }

    /**
     * Create a newly created resource in storage.
     */
    public function create(Request $request)
    {
        $payload = $request->all();
        $payload['password'] = 'password'; // Default password user
        $user = $this->userService->create($payload);
        $payload['user_id'] = $user->id;
        $this->studentService->create($payload);
        return redirect()->route('admin.mahasiswa')->with(['success' => 'Data mahasiswa berhasil dibuat.']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $payload = $request->all();
        $student = $this->studentService->update($id, $payload);
        $this->userService->update($student->user_id, $payload);
        return redirect()->route('admin.mahasiswa')->with(['success' => 'Data mahasiswa berhasil diperbarui.']);
    }

    /**
     * Delete the specified resource from storage.
     */
    public function delete($id)
    {
        $student = $this->studentService->get($id);
        $this->userService->delete($student->user_id);
        $this->studentService->delete($id);
        return redirect()->route('admin.mahasiswa')->with(['success' => 'Data mahasiswa berhasil dihapus.']);
    }

    public function resetPassword(Request $request, $id)
    {
        $student = $this->studentService->get($id);
        $user = $this->userService->get($student->user_id);
        $this->userService->update($user, [
            'password' => $student->number,
        ]);
        Mail::to($user->email)->send(new UserResetPassword([
            'user_name' => $user->name,
        ]));
        return redirect()->route('admin.mahasiswa')->with(['success' => 'Berhasil reset password akun mahasiswa.']);
    }
}
