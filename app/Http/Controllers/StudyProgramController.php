<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\StudyProgramService;
use Illuminate\Http\Request;

class StudyProgramController extends Controller
{
    private StudyProgramService $studyProgramService;

    public function __construct()
    {
        $this->studyProgramService = new StudyProgramService();
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // $payload = $request->all();
        // $perPage = data_get($payload, 'per_page', 12);
        // $columns = data_get($payload, 'columns', ['*']);
        // $pageName = data_get($payload, 'page_name', 'page');
        // $page = data_get($payload, 'page', 1);
        $search = $request->input('search');
        $studyPrograms = $this->studyProgramService->repository->model
            ->select([
                'study_programs.*',
            ])
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('code', 'like', "%$search%");
            })
            ->orderBy('updated_at', 'desc')
            ->get();
        // ->paginate($perPage, $columns, $pageName, $page);
        return ok(['study_programs' => $studyPrograms]);
    }

    /**
     * Create a newly created resource in storage.
     */
    public function create(Request $request)
    {
        $studyProgram = $this->studyProgramService->create($request->all());
        return created($studyProgram);
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $studyProgram = $this->studyProgramService->get($id);
        return ok($studyProgram);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $studyProgram = $this->studyProgramService->update($id, $request->all());
        return ok($studyProgram);
    }

    /**
     * Delete the specified resource from storage.
     */
    public function delete($id)
    {
        $studyProgram = $this->studyProgramService->delete($id);
        return no_content($studyProgram);
    }
}
