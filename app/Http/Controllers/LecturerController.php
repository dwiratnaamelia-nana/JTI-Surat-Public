<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\LecturerService;
use Illuminate\Http\Request;

class LecturerController extends Controller
{
    private LecturerService $lecturerService;

    public function __construct()
    {
        $this->lecturerService = new LecturerService();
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
        $lecturers = $this->lecturerService->repository->model
            ->select([
                'lecturers.*',
            ])
            ->when($search, function ($q) use ($search) {
                $q->where('number', 'like', "%$search%");
            })
            ->orderBy('updated_at', 'desc')
            ->get();
        // ->paginate($perPage, $columns, $pageName, $page);
        return ok(['lecturers' => $lecturers]);
    }

    /**
     * Create a newly created resource in storage.
     */
    public function create(Request $request)
    {
        $lecturer = $this->lecturerService->create($request->all());
        return created($lecturer);
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $lecturer = $this->lecturerService->get($id);
        return ok($lecturer);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $lecturer = $this->lecturerService->update($id, $request->all());
        return ok($lecturer);
    }

    /**
     * Delete the specified resource from storage.
     */
    public function delete($id)
    {
        $lecturer = $this->lecturerService->delete($id);
        return no_content($lecturer);
    }
}