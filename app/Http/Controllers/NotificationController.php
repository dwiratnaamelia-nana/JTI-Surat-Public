<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    private NotificationService $notificationService;

    public function __construct()
    {
        $this->notificationService = new NotificationService();
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $payload = $request->all();
        $perPage = data_get($payload, 'per_page', 12);
        $columns = data_get($payload, 'columns', ['*']);
        $pageName = data_get($payload, 'page_name', 'page');
        $page = data_get($payload, 'page', 1);
        $notifications = $this->notificationService->repository->model
            ->select([
                'notifications.*',
            ])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage, $columns, $pageName, $page);
        return ok(['notifications' => $notifications]);
    }

    /**
     * Create a newly created resource in storage.
     */
    // public function create(Request $request)
    // {
    //     $notification = $this->notificationService->create($request->all());
    //     return created($notification);
    // }

    /**
     * Show the specified resource.
     */
    // public function show($id)
    // {
    //     $notification = $this->notificationService->get($id);
    //     return ok($notification);
    // }

    /**
     * Update the specified resource in storage.
     */
    public function read(Request $request, $id)
    {
        $payload['read_at'] = now();
        $notification = $this->notificationService->update($id, $request->all());
        return ok($notification);
    }

    /**
     * Delete the specified resource from storage.
     */
    // public function delete($id)
    // {
    //     $notification = $this->notificationService->delete($id);
    //     return no_content($notification);
    // }
}